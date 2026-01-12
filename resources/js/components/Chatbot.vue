<template>
    <div class="z-20">
        <!-- Floating Icon -->
        <div
            class="fixed bottom-8 right-8 w-14 h-14 z-20 bg-gradient-to-r from-green-500 to-green-600 rounded-full flex items-center justify-center cursor-pointer shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-110"
            @click="handleIconClick"
            aria-label="Open chat"
        >
            <!-- Dynamic Icon -->
            <i
                :class="[
                    isModalOpen ? 'fas fa-times' : 'fas fa-comment',
                    'text-white text-2xl transform transition-transform duration-300',
                ]"
            ></i>
        </div>

        <!-- Chat Modal -->
        <div
            v-if="isModalOpen"
            class="fixed bottom-24 z-20 right-8 w-96 h-[500px] bg-white rounded-xl shadow-2xl flex flex-col overflow-hidden transform transition-all duration-300"
        >
            <!-- Modal Header -->
            <div
                class="flex items-center justify-between p-6 bg-gradient-to-r from-green-500 to-green-600"
            >
                <h3 class="text-xl font-semibold text-white">
                    Virtual Assistant
                </h3>
                <!-- Language Selector -->
                <select
                    v-model="selectedLanguage"
                    @change="updateLanguage"
                    class="mt-2 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                    aria-label="Select language"
                >
                    <option value="en-US">English</option>
                    <option value="ar-SA">Arabic</option>
                    <option value="zh-CN">Chinese</option>
                    <option value="fr-FR">French</option>
                    <option value="de-DE">German</option>
                    <option value="ja-JP">Japanese</option>
                    <option value="tr-TR">Turkish</option>
                    <option value="es-ES">Spanish</option>
                    <option value="sw-KE">Swahili (Kenya)</option>
                    <option value="sw-TZ">Swahili (Tanzania)</option>
                </select>
            </div>

            <!-- Chat Display Area -->
            <div
                class="flex-1 p-6 overflow-y-auto bg-gray-50"
                ref="chatContainer"
            >
                <!-- Messages -->
                <div
                    v-for="(message, index) in messages"
                    :key="index"
                    :class="[
                        'flex mb-6',
                        message.sender === 'user'
                            ? 'justify-end'
                            : 'justify-start',
                    ]"
                >
                    <div
                        :class="[
                            'flex items-start gap-3',
                            message.sender === 'user' ? 'flex-row-reverse' : '',
                        ]"
                    >
                        <!-- Fixed Icon Container -->
                        <div
                            class="w-10 h-10 flex-shrink-0 rounded-full flex items-center justify-center shadow-md"
                            :class="[
                                message.sender === 'user'
                                    ? 'bg-blue-500'
                                    : 'bg-gray-700',
                            ]"
                        >
                            <i
                                :class="[
                                    message.sender === 'user'
                                        ? 'fas fa-user'
                                        : 'fas fa-robot',
                                    'text-white text-lg',
                                ]"
                            ></i>
                        </div>

                        <!-- Message Container -->
                        <div
                            :class="[
                                'p-4 rounded-lg max-w-[70%] shadow-sm cursor-pointer',
                                message.sender === 'user'
                                    ? 'bg-blue-500 text-white'
                                    : 'bg-white text-gray-800',
                            ]"
                            @click="
                                message.sender === 'bot' &&
                                    speakBotResponse(message.text)
                            "
                        >
                            <span>
                                {{ message.text }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Loading Spinner -->
                <div v-if="isLoading" class="flex justify-start mb-6">
                    <div class="flex items-center gap-3">
                        <!-- Bot Icon -->
                        <div
                            class="w-10 h-10 flex-shrink-0 rounded-full flex items-center justify-center shadow-md bg-gray-700"
                        >
                            <i class="fas fa-robot text-white text-lg"></i>
                        </div>

                        <!-- Spinner -->
                        <div
                            class="p-4 rounded-lg max-w-[70%] shadow-sm bg-white text-gray-800 flex items-center gap-2"
                        >
                            <i
                                class="fas fa-spinner fa-spin text-green-500"
                            ></i>
                            <span>Responding...</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Input Box -->
            <div class="p-6 border-t border-gray-200 bg-white">
                <div class="flex items-center gap-3">
                    <!-- Microphone Button -->
                    <button
                        @click="toggleVoiceInput"
                        :disabled="isLoading"
                        :class="[
                            'flex items-center justify-center w-12 h-12 rounded-full transition-colors duration-200 shadow-md hover:shadow-lg',
                            isListening
                                ? 'bg-red-500 hover:bg-red-600'
                                : 'bg-green-500 hover:bg-green-600',
                            isLoading ? 'opacity-50 cursor-not-allowed' : '',
                        ]"
                        aria-label="Toggle voice input"
                    >
                        <i
                            :class="[
                                isListening
                                    ? 'fas fa-microphone-slash'
                                    : 'fas fa-microphone',
                                'text-white text-lg',
                            ]"
                        ></i>
                    </button>

                    <!-- Input Box -->
                    <input
                        v-model="userInput"
                        @keyup.enter="sendMessage"
                        type="text"
                        placeholder="Type your question..."
                        :disabled="isLoading"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                        aria-label="Type your question"
                    />

                    <!-- Send Button -->
                    <button
                        @click="sendMessage"
                        :disabled="isLoading"
                        class="flex items-center justify-center w-12 h-12 bg-green-500 hover:bg-green-600 rounded-full transition-colors duration-200 shadow-md hover:shadow-lg disabled:opacity-50 disabled:cursor-not-allowed"
                        aria-label="Send message"
                    >
                        <i class="fas fa-paper-plane text-white text-lg"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from "axios";

export default {
    data() {
        return {
            isModalOpen: false,
            userInput: "",
            messages: [],
            isListening: false,
            recognition: null,
            synth: null,
            isLoading: false,
            femaleVoice: null,
            selectedLanguage: "en-US",
            isVoiceInput: false,
        };
    },
    methods: {
        handleIconClick() {
            this.toggleModal();
            this.resetMessages();
        },
        toggleModal() {
            this.isModalOpen = !this.isModalOpen;
        },
        resetMessages() {
            this.messages = [];
        },
        async sendMessage() {
            if (this.userInput.trim() === "" || this.isLoading) return;

            this.isLoading = true;
            this.messages.push({ sender: "user", text: this.userInput });

            this.scrollToBottom();

            try {
                const response = await axios.post("/chat", {
                    message: this.userInput,
                    language: this.selectedLanguage,
                });

                const botResponse = response.data.reply;

                // Immediately add the bot's response to the messages array
                this.messages.push({ sender: "bot", text: "" });
                this.scrollToBottom();
                this.pushBotResponse(botResponse);
            } catch (error) {
                console.error("Error sending message:", error);
                this.messages.push({
                    sender: "bot",
                    text: "Sorry, I couldn't process your request.",
                });
                this.scrollToBottom();
            } finally {
                this.isLoading = false;
                this.isVoiceInput = false;
                this.userInput = ""; // Clear the input box
            }
        },
        pushBotResponse(text) {
            // Update the message text before speaking
            const lastBotMessageIndex = this.messages.length - 1;
            this.messages[lastBotMessageIndex].text = text;

            // Now call the speak function
            this.speakBotResponse(text);
        },
        toggleVoiceInput() {
            if (this.isListening) {
                this.stopVoiceInput();
            } else {
                this.startVoiceInput();
            }
        },
        startVoiceInput() {
            this.isListening = true;
            this.isVoiceInput = true;
            this.recognition.start();
        },
        stopVoiceInput() {
            this.recognition.stop();
            this.isListening = false;
            this.isVoiceInput = false;
        },
        speakBotResponse(text) {
            if (!this.synth) {
                this.synth = window.speechSynthesis;
            }

            const voices = this.synth.getVoices();
            this.femaleVoice = voices.find(
                (voice) =>
                    voice.lang === this.selectedLanguage &&
                    voice.name.includes("Female")
            );

            if (!this.femaleVoice) {
                this.femaleVoice = voices.find(
                    (voice) => voice.lang === this.selectedLanguage
                );
            }

            if (!this.femaleVoice && this.selectedLanguage.startsWith("sw")) {
                this.femaleVoice = voices.find(
                    (voice) =>
                        voice.lang === "en-US" && voice.name.includes("Female")
                );
                if (this.femaleVoice) {
                    console.warn(
                        "Swahili voice not found. Falling back to English."
                    );
                }
            }

            if (this.femaleVoice) {
                const utterance = new SpeechSynthesisUtterance(text);
                utterance.lang = this.selectedLanguage;
                utterance.rate = 1;
                utterance.pitch = 1;
                utterance.voice = this.femaleVoice;

                // Split the text into characters
                const characters = Array.from(text);
                let currentCharIndex = 0;

                // Function to update the displayed text
                const updateText = () => {
                    const displayedText = characters
                        .slice(0, currentCharIndex + 1)
                        .join("");
                    const lastMessageIndex = this.messages.length - 1;
                    if (this.messages[lastMessageIndex].sender === "bot") {
                        this.messages[lastMessageIndex].text = displayedText;
                    }
                };

                // Listen for the 'boundary' event to detect when a character is spoken
                utterance.onboundary = (event) => {
                    if (event.name === "word" || event.name === "sentence") {
                        // Update the displayed text for each character
                        currentCharIndex = event.charIndex;
                        updateText();
                    }
                };

                // Ensure the final word is displayed after speech synthesis completes
                utterance.onend = () => {
                    const lastMessageIndex = this.messages.length - 1;
                    if (this.messages[lastMessageIndex].sender === "bot") {
                        // Update the text to the full response
                        this.messages[lastMessageIndex].text = text;
                        this.scrollToBottom(); // Ensure the UI rerenders
                    }
                };

                // Start speaking
                this.synth.speak(utterance);

                // Use a delay-based approach to update the text
                if (this.selectedLanguage === "zh-CN") {
                    const delay = 300; // Delay between characters (in milliseconds)
                    characters.forEach((_, index) => {
                        setTimeout(() => {
                            currentCharIndex = index;
                            updateText();
                        }, delay * index); // Schedule updates with a delay
                    });
                }
            } else {
                console.error(
                    "No suitable voice found for the selected language."
                );
            }
        },
        updateLanguage() {
            this.recognition.lang = this.selectedLanguage;
            this.femaleVoice = null; // Reset voice to update on next speak
        },
        scrollToBottom() {
            this.$nextTick(() => {
                const chatContainer = this.$refs.chatContainer;
                chatContainer.scrollTop = chatContainer.scrollHeight;
            });
        },
    },
    mounted() {
        this.recognition = new (window.SpeechRecognition ||
            window.webkitSpeechRecognition)();
        this.recognition.lang = this.selectedLanguage;
        this.recognition.continuous = true; // Keep listening
        this.recognition.interimResults = true; // Return partial results
        this.recognition.maxAlternatives = 1;

        let silenceTimeout;

        this.recognition.onresult = (event) => {
            let transcript = "";
            for (let i = event.resultIndex; i < event.results.length; i++) {
                transcript += event.results[i][0].transcript;
            }
            this.userInput = transcript;

            // Reset the silence timeout
            clearTimeout(silenceTimeout);
            silenceTimeout = setTimeout(() => {
                if (this.isListening) {
                    // Automatically send the message after a short delay
                    this.sendMessage();
                    this.stopVoiceInput(); // Stop listening after sending
                }
            }, 2000); // 2-second delay before sending
        };

        this.recognition.onerror = (event) => {
            console.error("Speech recognition error:", event.error);
            this.stopVoiceInput();
        };

        this.recognition.onend = () => {
            if (this.isListening) {
                // Restart recognition if it ends unexpectedly
                this.recognition.start();
            }
        };
    },
    beforeUnmount() {
        if (this.recognition) {
            this.recognition.stop();
        }
        if (this.synth) {
            this.synth.cancel();
        }
    },
};
</script>

<style>
/* Custom scrollbar */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Microphone button animation */
@keyframes pulse {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.1);
    }
    100% {
        transform: scale(1);
    }
}

.bg-red-500 {
    animation: pulse 1.5s infinite;
}

/* Spinner Animation */
@keyframes spin {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}

.fa-spinner {
    animation: spin 1s linear infinite;
}
</style>
