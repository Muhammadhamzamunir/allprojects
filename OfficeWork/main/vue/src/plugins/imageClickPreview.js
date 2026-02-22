export default {
    install(app) {
        const handleClick = (e) => {
            e.stopPropagation(); // ✅ prevent parent click
            const src = e.target.getAttribute('src');
            if (src) {
                const event = new CustomEvent('preview-image', { detail: src });
                window.dispatchEvent(event);
            }
        };

        const enhanceImage = (img) => {
            if (img._hasPreviewListener) return;
            if (img.hasAttribute('data-no-preview')) return; // 👈 Skip marked images

            // img.addEventListener('click', (e) => {
            //     e.stopPropagation(); // block parent click
            //     const src = img.getAttribute('src');
            //     if (src) {
            //         const event = new CustomEvent('preview-image', { detail: src });
            //         window.dispatchEvent(event);
            //     }
            // });
            //
            // img._hasPreviewListener = true;
        };





        // Initial scan of all images
        document.querySelectorAll('img').forEach(enhanceImage);

        // Observe DOM for new <img> elements
        const observer = new MutationObserver((mutations) => {
            for (const mutation of mutations) {
                mutation.addedNodes.forEach((node) => {
                    if (node.nodeType === 1) {
                        if (node.tagName === 'IMG') {
                            enhanceImage(node);
                        } else {
                            node.querySelectorAll?.('img')?.forEach(enhanceImage);
                        }
                    }
                });
            }
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true,
        });
    }
};
