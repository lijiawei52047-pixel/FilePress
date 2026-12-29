var FilepressMediaResponsive = {
    data() {
        return {
            ispc: window.innerWidth > 768,
            MobilePanel: ''
        };
    },
    methods: {
        handleIsPc() {
            const ispc = window.innerWidth > 768;
            if (this.ispc !== ispc) {
                this.ispc = ispc;
                this.MobileClosePanel();
            }
        },
        MobileTogglePanel(panel) {
            if (!this.ispc) {
                this.MobilePanel = this.MobilePanel === panel ? '' : panel;
            }
        },
        MobileClosePanel() {
            this.MobilePanel = '';
        },
        MobileViewportResize() {
            this.handleIsPc();
            if (typeof this.DocumentResize === 'number') {
                this.DocumentResize += 1;
            }
            this.$nextTick(() => {
                const layout = this.$refs.RefImageLayout;
                if (layout) {
                    layout.updateImageData();
                    this.MediaRefreshVisibleImages();
                }
            });
        },
        MediaImageLoaded(data) {
            this.Imagereturnparam(data);
            this.MediaRefreshVisibleImages();
        },
        MediaRefreshVisibleImages() {
            window.clearTimeout(this._mediaRefreshTimer);
            // The gallery throttles visibility updates for 30ms; keep the last update.
            this._mediaRefreshTimer = window.setTimeout(() => {
                this.$nextTick(() => {
                    const layout = this.$refs.RefImageLayout;
                    if (layout) layout.HandleElScrollbar('complete');
                });
            }, 50);
        },
        MobileImageClick(event) {
            this.ImageClick(event);
            if (this.ispc || (event.CheckedKeys && event.CheckedKeys.length !== 1)) return;
            const item = this.ImageDataParam.data.find(image => image.rid === event.id);
            if (item) this.ImageDetails(item);
        }
    },
    mounted() {
        this._mediaViewportResize = this.MobileViewportResize.bind(this);
        this._mediaPanelEscape = event => {
            if (event.key === 'Escape') this.MobileClosePanel();
        };
        window.addEventListener('resize', this._mediaViewportResize);
        window.addEventListener('keydown', this._mediaPanelEscape);
    },
    beforeUnmount() {
        window.clearTimeout(this._mediaRefreshTimer);
        window.removeEventListener('resize', this._mediaViewportResize);
        window.removeEventListener('keydown', this._mediaPanelEscape);
    }
};
