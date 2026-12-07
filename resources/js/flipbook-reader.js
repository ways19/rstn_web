import { PageFlip } from 'page-flip';
import * as pdfjsLib from 'pdfjs-dist';

// Use .js extension (not .mjs) so PHP's built-in server serves it with text/javascript MIME type
pdfjsLib.GlobalWorkerOptions.workerSrc = '/vendor/pdfjs/pdf.worker.min.js';

function normalizePdfUrl(url) {
    if (!url) return url;
    try {
        const parsed = new URL(url, window.location.origin);
        if ((parsed.pathname.startsWith('/storage/') || parsed.pathname.startsWith('/media/perpustakaan/baca/')) && parsed.origin !== window.location.origin) {
            return window.location.origin + parsed.pathname + parsed.search;
        }
        return parsed.toString();
    } catch (_) {
        return url;
    }
}

export class PdfFlipbookReader {
    constructor(hostElement, callbacks = {}) {
        this.hostElement = hostElement;
        this.callbacks = callbacks;
        this.pageFlip = null;
        this.pdfDoc = null;
        this.loadingTask = null;
        this.destroyed = false;
        this.totalPages = 0;
        this.currentPage = 0;
        this.isPortrait = false;
        this.showCover = true;
        this.isFlipping = false;
        this.pageWidth = 420;
        this.pageHeight = 594;
        this.renderDpr = 2.25;
        this.pageSlots = [];
        this.renderedPages = new Set();
        this.renderingPages = new Set();
    }

    async load(url) {
        this.destroy(false);
        this.destroyed = false;

        try {
            this.callbacks.onProgress?.({ stage: 'downloading', current: 0, total: 0 });

            const resolvedUrl = normalizePdfUrl(url);
            this.loadingTask = pdfjsLib.getDocument({
                url: resolvedUrl,
                cMapPacked: true,
                disableRange: true,
                disableStream: true,
            });

            this.pdfDoc = await this.loadingTask.promise;
            if (this.destroyed) return;

            this.totalPages = this.pdfDoc.numPages;

            // Measure first page to preserve true aspect ratio
            const firstPage = await this.pdfDoc.getPage(1);
            if (this.destroyed) return;

            const baseViewport = firstPage.getViewport({ scale: 1 });
            const aspectRatio = baseViewport.width / baseViewport.height;

            const { pageWidth, pageHeight, isPortrait, showCover } = this.computeLayout(aspectRatio);
            this.pageWidth = pageWidth;
            this.pageHeight = pageHeight;
            this.isPortrait = isPortrait;
            this.showCover = showCover;

            // Ultra-sharp HiDPI DPR (safe for large books because lazy rendering only keeps nearby pages in RAM)
            this.renderDpr = Math.min(Math.max((window.devicePixelRatio || 1) * 2.5, 3.25), 4.0);

            const initialRenderCount = Math.min(this.totalPages, this.isPortrait ? 2 : 4);
            this.callbacks.onProgress?.({ stage: 'rendering', current: 0, total: initialRenderCount });

            this.hostElement.innerHTML = '';
            const spreadWidth = isPortrait ? pageWidth : pageWidth * 2;
            this.hostElement.style.width = `${spreadWidth}px`;
            this.hostElement.style.height = `${pageHeight}px`;

            const bookEl = document.createElement('div');
            bookEl.className = 'flipbook-stage-inner';
            bookEl.style.width = `${spreadWidth}px`;
            bookEl.style.height = `${pageHeight}px`;
            this.hostElement.appendChild(bookEl);

            this.pageSlots = [];
            this.renderedPages = new Set();
            this.renderingPages = new Set();

            // Create lightweight page shells for ALL pages immediately (fast even for 700+ page e-books)
            const pageElements = [];
            for (let pageNum = 1; pageNum <= this.totalPages; pageNum++) {
                const pageDiv = document.createElement('div');
                pageDiv.className = 'flipbook-page bg-white relative overflow-hidden select-none';
                if (showCover && (pageNum === 1 || (pageNum === this.totalPages && this.totalPages > 1))) {
                    pageDiv.setAttribute('data-density', 'hard');
                } else {
                    pageDiv.setAttribute('data-density', 'soft');
                }

                const slot = document.createElement('div');
                slot.className = 'w-full h-full flex items-center justify-center bg-white text-slate-400 text-xs font-medium';
                slot.innerHTML = `<span class="opacity-60">Hal. ${pageNum}</span>`;

                const spineOverlay = document.createElement('div');
                spineOverlay.className = 'flipbook-spine-shadow pointer-events-none absolute inset-0';

                pageDiv.appendChild(slot);
                pageDiv.appendChild(spineOverlay);
                bookEl.appendChild(pageDiv);
                pageElements.push(pageDiv);
                this.pageSlots.push(slot);
            }

            // Render initial visible pages right away before showing the book
            for (let pageNum = 1; pageNum <= initialRenderCount; pageNum++) {
                if (this.destroyed) return;
                await this.renderPage(pageNum, pageNum === 1 ? firstPage : null);
                if (this.destroyed) return;
                this.callbacks.onProgress?.({
                    stage: 'rendering',
                    current: pageNum,
                    total: initialRenderCount,
                });
            }

            if (this.destroyed) return;

            this.pageFlip = new PageFlip(bookEl, {
                width: pageWidth,
                height: pageHeight,
                size: 'fixed',
                minWidth: 220,
                maxWidth: 900,
                minHeight: 300,
                maxHeight: 1200,
                maxShadowOpacity: 0.35,
                showCover: showCover,
                usePortrait: isPortrait,
                mobileScrollSupport: false,
                drawShadow: true,
                flippingTime: 850,
                startZIndex: 0,
                autoSize: true,
                clickEventForward: false,
                useMouseEvents: false,
                showPageCorners: false,
            });

            this.pageFlip.loadFromHTML(pageElements);

            this.pageFlip.on('flip', (e) => {
                this.currentPage = e.data;
                this.emitPageState();
                this.ensureWindowRendered(this.currentPage);
            });

            this.pageFlip.on('changeState', (e) => {
                this.isFlipping = e.data === 'flipping';
            });

            this.pageFlip.on('changeOrientation', (e) => {
                this.isPortrait = e.data === 'portrait';
                this.emitPageState();
            });

            this.currentPage = 0;
            this.callbacks.onReady?.({
                totalPages: this.totalPages,
                isPortrait: this.isPortrait,
                pageLabel: this.formatPageLabel(),
            });
            this.emitPageState();

            // Pre-render the next couple of pages quietly in the background
            this.ensureWindowRendered(0);
        } catch (err) {
            if (this.destroyed) return;
            console.error('PDF Flipbook error:', err);
            this.callbacks.onError?.(err);
        }
    }

    async renderPage(pageNum, preloadedPage = null) {
        if (this.destroyed || !this.pdfDoc) return;
        if (pageNum < 1 || pageNum > this.totalPages) return;
        if (this.renderedPages.has(pageNum) || this.renderingPages.has(pageNum)) return;

        const slot = this.pageSlots[pageNum - 1];
        if (!slot) return;

        this.renderingPages.add(pageNum);
        try {
            const page = preloadedPage || await this.pdfDoc.getPage(pageNum);
            if (this.destroyed) return;

            const pv = page.getViewport({ scale: 1 });
            const scale = (this.pageWidth / pv.width) * this.renderDpr;
            const viewport = page.getViewport({ scale });

            const canvas = document.createElement('canvas');
            canvas.width = Math.max(1, Math.floor(viewport.width));
            canvas.height = Math.max(1, Math.floor(viewport.height));
            canvas.className = 'w-full h-full block bg-white';

            const ctx = canvas.getContext('2d', { alpha: false });
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            await page.render({
                canvasContext: ctx,
                viewport,
            }).promise;

            if (this.destroyed) return;

            slot.innerHTML = '';
            slot.appendChild(canvas);
            this.renderedPages.add(pageNum);
        } catch (err) {
            if (!this.destroyed) {
                console.warn(`Gagal merender halaman ${pageNum}:`, err);
            }
        } finally {
            this.renderingPages.delete(pageNum);
        }
    }

    async ensureWindowRendered(pageIndex) {
        if (this.destroyed || !this.pdfDoc) return;
        const center = pageIndex + 1;
        const start = Math.max(1, center - 2);
        const end = Math.min(this.totalPages, center + 5);

        for (let p = start; p <= end; p++) {
            if (this.destroyed) return;
            if (!this.renderedPages.has(p) && !this.renderingPages.has(p)) {
                await this.renderPage(p);
            }
        }

        // Release far-away canvases on large books (> 30 pages) to keep browser memory light
        if (this.totalPages > 30) {
            for (const p of Array.from(this.renderedPages)) {
                if (Math.abs(p - center) > 14) {
                    const slot = this.pageSlots[p - 1];
                    if (slot) {
                        slot.innerHTML = `<span class="opacity-60">Hal. ${p}</span>`;
                    }
                    this.renderedPages.delete(p);
                }
            }
        }
    }

    resize() {
        if (this.pageFlip && typeof this.pageFlip.update === 'function') {
            try {
                this.pageFlip.update();
            } catch (_) {}
        }
    }

    computeLayout(aspectRatio) {
        const stageEl = this.hostElement.closest('[data-flipbook-stage]');
        const rawW = (stageEl && stageEl.clientWidth > 0) ? stageEl.clientWidth : window.innerWidth;
        const rawH = (stageEl && stageEl.clientHeight > 0) ? stageEl.clientHeight : (window.innerHeight - 120);

        const isPortrait = window.innerWidth < 768 || this.totalPages === 1;
        // 2-page leaflets open directly side-by-side (left = page 1, right = page 2); 3+ page books use cover mode
        const showCover = !isPortrait && this.totalPages > 2;

        const sideReserve = isPortrait ? 24 : 120;
        const availW = Math.max(rawW - sideReserve, 280);
        const availH = Math.max(rawH - 32, 340);

        const maxSingleW = isPortrait ? Math.min(availW, 600) : Math.min(Math.floor(availW / 2), 600);
        const maxSingleH = Math.min(availH, 860);

        let pageWidth = maxSingleW;
        let pageHeight = Math.round(pageWidth / aspectRatio);

        if (pageHeight > maxSingleH) {
            pageHeight = maxSingleH;
            pageWidth = Math.round(pageHeight * aspectRatio);
        }

        pageWidth = Math.max(pageWidth, 240);
        pageHeight = Math.max(pageHeight, 320);

        return { pageWidth, pageHeight, isPortrait, showCover };
    }

    formatPageLabel() {
        if (!this.totalPages) return '0 / 0';
        const first = this.currentPage + 1;
        if (this.isPortrait || this.totalPages === 1) {
            return `Hal. ${first} dari ${this.totalPages}`;
        }
        if (this.showCover && first === 1) {
            return `Sampul (Hal. 1) dari ${this.totalPages}`;
        }
        const second = Math.min(first + 1, this.totalPages);
        if (second > first) {
            return `Hal. ${first}–${second} dari ${this.totalPages}`;
        }
        return `Hal. ${first} dari ${this.totalPages}`;
    }

    emitPageState() {
        const isTwoPageSpreadOnly = !this.isPortrait && !this.showCover && this.totalPages === 2;
        this.callbacks.onPageChange?.({
            currentPage: this.currentPage,
            totalPages: this.totalPages,
            canPrev: isTwoPageSpreadOnly ? false : this.currentPage > 0,
            canNext: isTwoPageSpreadOnly ? false : this.currentPage < this.totalPages - 1,
            pageLabel: this.formatPageLabel(),
        });
    }

    flipNext() {
        if (this.pageFlip && !this.isFlipping && this.currentPage < this.totalPages - 1) {
            this.pageFlip.flipNext('bottom');
        }
    }

    flipPrev() {
        if (this.pageFlip && !this.isFlipping && this.currentPage > 0) {
            this.pageFlip.flipPrev('bottom');
        }
    }

    turnToPage(pageIndex) {
        if (this.pageFlip && pageIndex >= 0 && pageIndex < this.totalPages) {
            this.pageFlip.flip(pageIndex);
        }
    }

    destroy(markDestroyed = true) {
        if (markDestroyed) {
            this.destroyed = true;
        }
        this.isFlipping = false;
        this.pageSlots = [];
        this.renderedPages.clear();
        this.renderingPages.clear();
        if (this.pageFlip) {
            try {
                this.pageFlip.destroy();
            } catch (_) {}
            this.pageFlip = null;
        }
        if (this.loadingTask) {
            try {
                this.loadingTask.destroy();
            } catch (_) {}
            this.loadingTask = null;
        }
        if (this.pdfDoc) {
            try {
                this.pdfDoc.destroy();
            } catch (_) {}
            this.pdfDoc = null;
        }
        if (this.hostElement) {
            this.hostElement.innerHTML = '';
        }
    }
}
