class FloatingIcons {
    constructor() {
        this.icons = [];
        this.mouseX = 0;
        this.mouseY = 0;
        this.canvas = null;
        this.ctx = null;
        this.animationId = null;
        this.images = [];
        this.imagesLoaded = 0;
        
        this.imageSources = [
            '/icons/car.png',
            '/icons/construction.png',
            '/icons/football.png',
            '/icons/iphone.png',
            '/icons/monitor.png',
            '/icons/pot.png',
            '/icons/tag.png'
        ];
        
        // Different colors for each icon type
        this.iconColors = [
            '#2C4251',  // car - Blue
            '#B6C649',  // construction - Green
            '#D16666',  // football - Pink/Red
            '#7C9CB5',  // iphone - Light Blue
            '#E8B04B',  // monitor - Gold
            '#9B6B9E',  // pot - Purple
            '#5DADE2'   // tag - Sky Blue
        ];
        
        this.init();
    }
    
    init() {
        this.loadImages();
        this.createCanvas();
        this.setupEventListeners();
    }
    
    loadImages() {
        this.imageSources.forEach((src, index) => {
            const img = new Image();
            img.onload = () => {
                this.imagesLoaded++;
                if (this.imagesLoaded === this.imageSources.length) {
                    this.createIcons(25);
                    this.animate();
                }
            };
            img.onerror = () => {
                console.error('Failed to load image:', src);
                this.imagesLoaded++;
            };
            img.src = src;
            this.images[index] = img;
        });
    }
    
    createCanvas() {
        this.canvas = document.createElement('canvas');
        this.canvas.style.position = 'fixed';
        this.canvas.style.top = '0';
        this.canvas.style.left = '0';
        this.canvas.style.width = '100%';
        this.canvas.style.height = '100%';
        this.canvas.style.pointerEvents = 'none';
        this.canvas.style.zIndex = '-1';
        this.canvas.style.opacity = '0.3';
        
        document.body.insertBefore(this.canvas, document.body.firstChild);
        
        this.resize();
        this.ctx = this.canvas.getContext('2d');
    }
    
    resize() {
        this.canvas.width = window.innerWidth;
        this.canvas.height = window.innerHeight;
    }
    
    createIcons(count) {
        for (let i = 0; i < count; i++) {
            this.icons.push({
                x: Math.random() * window.innerWidth,
                y: Math.random() * window.innerHeight,
                vx: (Math.random() - 0.5) * 0.5,
                vy: (Math.random() - 0.5) * 0.5,
                size: 30 + Math.random() * 30,
                rotation: Math.random() * Math.PI * 2,
                rotationSpeed: (Math.random() - 0.5) * 0.02,
                imageIndex: Math.floor(Math.random() * this.images.length)
            });
        }
    }
    
    setupEventListeners() {
        window.addEventListener('mousemove', (e) => {
            this.mouseX = e.clientX;
            this.mouseY = e.clientY;
        });
        
        window.addEventListener('resize', () => {
            this.resize();
        });
    }
    
    drawIcon(icon) {
        const img = this.images[icon.imageIndex];
        if (!img || !img.complete) return;
        
        this.ctx.save();
        this.ctx.translate(icon.x, icon.y);
        this.ctx.rotate(icon.rotation);
        
        // Draw the icon with color tint
        this.ctx.globalAlpha = 0.7;
        
        // First draw the image
        this.ctx.drawImage(
            img,
            -icon.size / 2,
            -icon.size / 2,
            icon.size,
            icon.size
        );
        
        // Apply color overlay using composite mode
        this.ctx.globalCompositeOperation = 'source-atop';
        this.ctx.fillStyle = this.iconColors[icon.imageIndex] || '#2C4251';
        this.ctx.globalAlpha = 0.85;
        this.ctx.fillRect(
            -icon.size / 2,
            -icon.size / 2,
            icon.size,
            icon.size
        );
        
        this.ctx.restore();
    }
    
    updateIcon(icon) {
        const dx = this.mouseX - icon.x;
        const dy = this.mouseY - icon.y;
        const distance = Math.sqrt(dx * dx + dy * dy);
        const repelRadius = 150;
        
        if (distance < repelRadius && distance > 0) {
            const force = (repelRadius - distance) / repelRadius;
            const angle = Math.atan2(dy, dx);
            
            icon.vx -= Math.cos(angle) * force * 0.5;
            icon.vy -= Math.sin(angle) * force * 0.5;
        }
        
        icon.vx *= 0.98;
        icon.vy *= 0.98;
        
        icon.x += icon.vx;
        icon.y += icon.vy;
        icon.rotation += icon.rotationSpeed;
        
        if (icon.x < -icon.size) icon.x = this.canvas.width + icon.size;
        if (icon.x > this.canvas.width + icon.size) icon.x = -icon.size;
        if (icon.y < -icon.size) icon.y = this.canvas.height + icon.size;
        if (icon.y > this.canvas.height + icon.size) icon.y = -icon.size;
        
        if (Math.abs(icon.vx) < 0.1) icon.vx += (Math.random() - 0.5) * 0.1;
        if (Math.abs(icon.vy) < 0.1) icon.vy += (Math.random() - 0.5) * 0.1;
    }
    
    animate() {
        this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);
        
        this.icons.forEach(icon => {
            this.updateIcon(icon);
            this.drawIcon(icon);
        });
        
        this.animationId = requestAnimationFrame(() => this.animate());
    }
    
    destroy() {
        if (this.animationId) {
            cancelAnimationFrame(this.animationId);
        }
        if (this.canvas && this.canvas.parentNode) {
            this.canvas.parentNode.removeChild(this.canvas);
        }
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        new FloatingIcons();
    });
} else {
    new FloatingIcons();
}
