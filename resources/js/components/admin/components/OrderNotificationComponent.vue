<template>
    <div>
        <!-- Notification Bell Button with Badge -->
        <div class="relative">
            <button 
                @click="toggleNotifications"
                class="relative flex items-center justify-center w-10 h-10 rounded-full hover:bg-gray-100 transition-colors duration-200"
                :class="{ 'bg-primary/10': showDropdown }"
            >
                <i class="lab-line-notification text-xl"></i>
                
                <!-- Notification Badge -->
                <span 
                    v-if="unreadCount > 0"
                    class="absolute -top-1 -right-1 min-w-[20px] h-5 px-1 flex items-center justify-center text-xs font-bold text-white bg-red-500 rounded-full animate-pulse"
                >
                    {{ unreadCount > 99 ? '99+' : unreadCount }}
                </span>
            </button>
        </div>

        <!-- Notifications Dropdown -->
        <transition name="fade">
            <div 
                v-if="showDropdown"
                class="absolute top-full right-0 w-80 sm:w-96 mt-2 bg-white rounded-xl shadow-xl border border-gray-100 z-50 overflow-hidden"
            >
                <!-- Header -->
                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100 bg-gray-50">
                    <h3 class="font-semibold text-secondary">{{ $t('label.notifications') }}</h3>
                    <div class="flex items-center gap-2">
                        <button 
                            @click="toggleSound"
                            class="p-2 rounded-lg hover:bg-gray-200 transition-colors"
                            :title="soundEnabled ? $t('label.mute') : $t('label.unmute')"
                        >
                            <i :class="soundEnabled ? 'lab-line-volume-up' : 'lab-line-volume-off'" class="text-lg"></i>
                        </button>
                        <button 
                            v-if="unreadCount > 0"
                            @click="markAllAsRead"
                            class="text-xs text-primary hover:underline"
                        >
                            {{ $t('button.mark_all_read') }}
                        </button>
                    </div>
                </div>

                <!-- Notifications List -->
                <div class="max-h-[400px] overflow-y-auto">
                    <div 
                        v-if="notifications.length === 0"
                        class="flex flex-col items-center justify-center py-12 px-4 text-center"
                    >
                        <i class="lab-line-notification text-4xl text-gray-300 mb-3"></i>
                        <p class="text-gray-500 text-sm">{{ $t('message.no_notifications') }}</p>
                    </div>

                    <div v-else>
                        <div 
                            v-for="notification in notifications" 
                            :key="notification.id"
                            @click="handleNotificationClick(notification)"
                            class="flex items-start gap-3 px-4 py-3 border-b border-gray-50 cursor-pointer hover:bg-gray-50 transition-colors"
                            :class="{ 'bg-primary/5': !notification.read }"
                        >
                            <!-- Notification Icon -->
                            <div 
                                class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center"
                                :class="getNotificationIconClass(notification.type)"
                            >
                                <i :class="getNotificationIcon(notification.type)" class="text-lg"></i>
                            </div>

                            <!-- Notification Content -->
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-secondary line-clamp-2">
                                    {{ notification.title }}
                                </p>
                                <p class="text-xs text-gray-500 mt-1 line-clamp-2">
                                    {{ notification.message }}
                                </p>
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ formatTime(notification.created_at) }}
                                </p>
                            </div>

                            <!-- Unread Indicator -->
                            <div v-if="!notification.read" class="flex-shrink-0 w-2 h-2 bg-primary rounded-full"></div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div v-if="notifications.length > 0" class="px-4 py-3 border-t border-gray-100 bg-gray-50">
                    <router-link 
                        :to="{ name: 'admin.notifications' }"
                        class="block text-center text-sm text-primary font-medium hover:underline"
                        @click="showDropdown = false"
                    >
                        {{ $t('button.view_all_notifications') }}
                    </router-link>
                </div>
            </div>
        </transition>
    </div>
</template>

<script>
import notificationService from "../../../services/notificationService";

export default {
    name: "OrderNotificationComponent",
    data() {
        return {
            showDropdown: false,
            soundEnabled: true,
            pollingInterval: null,
            lastNotificationId: null,
        };
    },
    computed: {
        notifications() {
            return this.$store.getters['pushNotification/lists'] || [];
        },
        unreadCount() {
            return this.notifications.filter(n => !n.read).length;
        },
        setting() {
            return this.$store.getters['frontendSetting/lists'];
        }
    },
    mounted() {
        this.loadPreferences();
        this.fetchNotifications();
        this.startPolling();
        
        // Close dropdown when clicking outside
        document.addEventListener('click', this.handleOutsideClick);
    },
    beforeUnmount() {
        this.stopPolling();
        document.removeEventListener('click', this.handleOutsideClick);
    },
    methods: {
        toggleNotifications() {
            this.showDropdown = !this.showDropdown;
        },
        toggleSound() {
            this.soundEnabled = !this.soundEnabled;
            notificationService.setAudioEnabled(this.soundEnabled);
        },
        loadPreferences() {
            const audioEnabled = localStorage.getItem('notification_audio_enabled');
            if (audioEnabled !== null) {
                this.soundEnabled = audioEnabled === 'true';
            }
        },
        fetchNotifications() {
            this.$store.dispatch('pushNotification/lists', {
                paginate: 0,
                per_page: 20,
                order_column: 'id',
                order_type: 'desc'
            }).then(res => {
                // Check for new notifications
                if (this.notifications.length > 0) {
                    const latestId = this.notifications[0].id;
                    if (this.lastNotificationId && latestId > this.lastNotificationId) {
                        this.playNewOrderSound();
                        this.showBrowserNotification(this.notifications[0]);
                    }
                    this.lastNotificationId = latestId;
                }
            }).catch(err => {
                console.warn('Failed to fetch notifications:', err);
            });
        },
        startPolling() {
            // Poll for new notifications every 30 seconds
            this.pollingInterval = setInterval(() => {
                this.fetchNotifications();
            }, 30000);
        },
        stopPolling() {
            if (this.pollingInterval) {
                clearInterval(this.pollingInterval);
            }
        },
        playNewOrderSound() {
            if (this.soundEnabled) {
                notificationService.playOrderNotification();
            }
        },
        async showBrowserNotification(notification) {
            await notificationService.showBrowserNotification(notification.title, {
                body: notification.message,
                icon: '/images/required/theme-favicon-logo.png',
                onClick: () => {
                    this.handleNotificationClick(notification);
                }
            });
        },
        handleNotificationClick(notification) {
            // Mark as read
            if (!notification.read) {
                this.markAsRead(notification.id);
            }
            
            // Navigate based on notification type
            if (notification.order_id) {
                this.$router.push({ 
                    name: 'admin.order.show', 
                    params: { id: notification.order_id } 
                });
            }
            
            this.showDropdown = false;
        },
        markAsRead(id) {
            this.$store.dispatch('pushNotification/markAsRead', id);
        },
        markAllAsRead() {
            this.$store.dispatch('pushNotification/markAllAsRead');
        },
        handleOutsideClick(event) {
            if (this.showDropdown && !this.$el.contains(event.target)) {
                this.showDropdown = false;
            }
        },
        getNotificationIcon(type) {
            const icons = {
                'order': 'lab-line-bag',
                'order_confirmed': 'lab-fill-save',
                'order_delivered': 'lab-line-delivery',
                'order_canceled': 'lab-line-circle-cross',
                'payment': 'lab-line-dollar',
                'review': 'lab-line-star',
                'default': 'lab-line-notification'
            };
            return icons[type] || icons.default;
        },
        getNotificationIconClass(type) {
            const classes = {
                'order': 'bg-blue-100 text-blue-600',
                'order_confirmed': 'bg-green-100 text-green-600',
                'order_delivered': 'bg-emerald-100 text-emerald-600',
                'order_canceled': 'bg-red-100 text-red-600',
                'payment': 'bg-yellow-100 text-yellow-600',
                'review': 'bg-purple-100 text-purple-600',
                'default': 'bg-gray-100 text-gray-600'
            };
            return classes[type] || classes.default;
        },
        formatTime(timestamp) {
            const date = new Date(timestamp);
            const now = new Date();
            const diff = now - date;
            
            const minutes = Math.floor(diff / 60000);
            const hours = Math.floor(diff / 3600000);
            const days = Math.floor(diff / 86400000);
            
            if (minutes < 1) return this.$t('label.just_now');
            if (minutes < 60) return `${minutes} ${this.$t('label.minutes_ago')}`;
            if (hours < 24) return `${hours} ${this.$t('label.hours_ago')}`;
            if (days < 7) return `${days} ${this.$t('label.days_ago')}`;
            
            return date.toLocaleDateString();
        }
    }
};
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.2s ease, transform 0.2s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
    transform: translateY(-10px);
}
</style>
