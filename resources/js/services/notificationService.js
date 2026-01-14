/**
 * Notification Service - Production-level notification handling with audio
 * 
 * Handles all notification sounds and visual notifications for the e-commerce app
 * Similar to Amazon's notification system for order updates
 */

class NotificationService {
    constructor() {
        this.audioCache = {};
        this.audioEnabled = true;
        this.vibrationEnabled = true;
        this.defaultVolume = 0.7;
    }

    /**
     * Audio asset paths - centralized like major e-commerce apps
     */
    static AUDIO_ASSETS = {
        notification: '/audio/notification.mp3',
        orderReceived: '/audio/notification.mp3',
        orderConfirmed: '/audio/notification.mp3',
        addToCart: '/audio/notification.mp3',
        success: '/audio/notification.mp3',
        error: '/audio/notification.mp3',
    };

    /**
     * Preload audio files for faster playback
     */
    preloadAudio() {
        Object.keys(NotificationService.AUDIO_ASSETS).forEach(key => {
            this.audioCache[key] = new Audio(NotificationService.AUDIO_ASSETS[key]);
            this.audioCache[key].volume = this.defaultVolume;
            this.audioCache[key].preload = 'auto';
        });
    }

    /**
     * Play notification sound
     * @param {string} type - Type of notification sound
     * @param {number} volume - Optional volume (0-1)
     */
    playSound(type = 'notification', volume = null) {
        if (!this.audioEnabled) return;

        try {
            let audio = this.audioCache[type];
            
            if (!audio) {
                const src = NotificationService.AUDIO_ASSETS[type] || NotificationService.AUDIO_ASSETS.notification;
                audio = new Audio(src);
                this.audioCache[type] = audio;
            }

            audio.volume = volume || this.defaultVolume;
            audio.currentTime = 0;
            
            const playPromise = audio.play();
            if (playPromise !== undefined) {
                playPromise.catch(error => {
                    console.warn('Audio playback was prevented:', error);
                });
            }
        } catch (error) {
            console.warn('Failed to play notification sound:', error);
        }
    }

    /**
     * Play order received notification
     * Used when admin receives a new order (like Amazon seller notification)
     */
    playOrderNotification() {
        this.playSound('orderReceived');
        this.vibrate([200, 100, 200]);
    }

    /**
     * Play add to cart sound
     */
    playAddToCartSound() {
        this.playSound('addToCart', 0.4);
    }

    /**
     * Play success sound
     */
    playSuccessSound() {
        this.playSound('success', 0.5);
    }

    /**
     * Play error sound
     */
    playErrorSound() {
        this.playSound('error', 0.5);
    }

    /**
     * Vibrate device if supported
     * @param {number|Array} pattern - Vibration pattern
     */
    vibrate(pattern = 200) {
        if (!this.vibrationEnabled) return;
        
        if ('vibrate' in navigator) {
            navigator.vibrate(pattern);
        }
    }

    /**
     * Enable/disable audio
     * @param {boolean} enabled 
     */
    setAudioEnabled(enabled) {
        this.audioEnabled = enabled;
        localStorage.setItem('notification_audio_enabled', enabled.toString());
    }

    /**
     * Enable/disable vibration
     * @param {boolean} enabled 
     */
    setVibrationEnabled(enabled) {
        this.vibrationEnabled = enabled;
        localStorage.setItem('notification_vibration_enabled', enabled.toString());
    }

    /**
     * Set volume
     * @param {number} volume - Volume level (0-1)
     */
    setVolume(volume) {
        this.defaultVolume = Math.max(0, Math.min(1, volume));
        localStorage.setItem('notification_volume', this.defaultVolume.toString());
        
        // Update cached audio volumes
        Object.values(this.audioCache).forEach(audio => {
            audio.volume = this.defaultVolume;
        });
    }

    /**
     * Load user preferences from localStorage
     */
    loadPreferences() {
        const audioEnabled = localStorage.getItem('notification_audio_enabled');
        const vibrationEnabled = localStorage.getItem('notification_vibration_enabled');
        const volume = localStorage.getItem('notification_volume');

        if (audioEnabled !== null) {
            this.audioEnabled = audioEnabled === 'true';
        }
        if (vibrationEnabled !== null) {
            this.vibrationEnabled = vibrationEnabled === 'true';
        }
        if (volume !== null) {
            this.defaultVolume = parseFloat(volume);
        }
    }

    /**
     * Show browser notification
     * @param {string} title - Notification title
     * @param {object} options - Notification options
     */
    async showBrowserNotification(title, options = {}) {
        if (!('Notification' in window)) {
            console.warn('Browser notifications not supported');
            return;
        }

        let permission = Notification.permission;

        if (permission === 'default') {
            permission = await Notification.requestPermission();
        }

        if (permission === 'granted') {
            const notification = new Notification(title, {
                icon: '/images/required/theme-favicon-logo.png',
                badge: '/images/required/theme-favicon-logo.png',
                ...options
            });

            notification.onclick = () => {
                window.focus();
                notification.close();
                if (options.onClick) {
                    options.onClick();
                }
            };

            // Auto close after 5 seconds
            setTimeout(() => notification.close(), 5000);

            return notification;
        }
    }

    /**
     * Request notification permission
     */
    async requestPermission() {
        if ('Notification' in window) {
            const permission = await Notification.requestPermission();
            return permission === 'granted';
        }
        return false;
    }
}

// Create singleton instance
const notificationService = new NotificationService();

// Load preferences on initialization
notificationService.loadPreferences();

// Preload audio when DOM is ready
if (typeof document !== 'undefined') {
    document.addEventListener('DOMContentLoaded', () => {
        // Defer audio preloading to not block initial render
        setTimeout(() => {
            notificationService.preloadAudio();
        }, 2000);
    });
}

export default notificationService;
