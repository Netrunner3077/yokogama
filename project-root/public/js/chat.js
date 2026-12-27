class ChatBot {
    constructor() {
        this.faq = [
            {
                question: 'Какие способы оплаты вы принимаете?',
                answer: 'Мы принимаем наличные, банковские карты курьеру, а также онлайн-оплату на сайте (демо-режим).'
            },
            {
                question: 'Как долго готовится и доставляется заказ?',
                answer: 'Доставка занимает 45–60 минут. Бесплатная доставка действует при заказе от 1000 рублей.'
            },
            {
                question: 'Как забронировать столик?',
                answer: 'Откройте раздел «Заказ столика», выберите дату, время и количество гостей — мы подтвердим бронь по телефону.'
            },
            {
                question: 'Какие у вас часы работы?',
                answer: 'С понедельника по четверг мы работаем с 12:00 до 22:00, в пятницу и субботу — до 23:00, в воскресенье — до 21:00.'
            },
            {
                question: 'Есть ли у вас вегетарианские блюда?',
                answer: 'Да, у нас есть роллы и салаты без рыбы и мяса. Уточните состав блюда у официанта или в комментарии к заказу.'
            },
            {
                question: 'Где вы находитесь?',
                answer: 'Наш суши-бар находится по адресу: Москва, ул. Зелёной Рощи, 17.'
            },
            {
                question: 'Есть ли акции?',
                answer: 'Да, по будням с 16:00 до 19:00 действует акция «4-й ролл в подарок» при покупке трёх суши или роллов.'
            }
        ];

        this.initializeElements();
        this.setupEventListeners();
        this.showQuickQuestions();
    }

    initializeElements() {
        this.chatMessages = document.getElementById('chatMessages');
        this.userInput = document.getElementById('userInput');
        this.sendButton = document.getElementById('sendButton');
        this.quickQuestions = document.getElementById('quickQuestions');
        this.modal = document.getElementById('messengerModal');
        this.closeModal = document.getElementById('closeModal');
    }

    setupEventListeners() {
        this.sendButton.addEventListener('click', () => this.handleUserMessage());
        this.userInput.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                this.handleUserMessage();
            }
        });

        this.closeModal.addEventListener('click', () => this.hideMessengerModal());

        window.addEventListener('click', (event) => {
            if (event.target === this.modal) {
                this.hideMessengerModal();
            }
        });

        document.querySelectorAll('.messenger-btn').forEach((button) => {
            button.addEventListener('click', () => {
                this.redirectToMessenger(button.dataset.messenger || '');
            });
        });
    }

    showQuickQuestions() {
        this.quickQuestions.innerHTML = '';
        this.faq.slice(0, 4).forEach((item) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'quick-question';
            button.textContent = item.question;
            button.addEventListener('click', () => {
                this.userInput.value = item.question;
                this.handleUserMessage();
            });
            this.quickQuestions.appendChild(button);
        });
    }

    handleUserMessage() {
        const message = this.userInput.value.trim();
        if (!message) {
            return;
        }

        this.addMessage(message, 'user');
        this.userInput.value = '';

        window.setTimeout(() => {
            this.processMessage(message);
        }, 600);
    }

    processMessage(message) {
        const normalized = message.toLowerCase();
        const foundFAQ = this.faq.find((item) => {
            const question = item.question.toLowerCase();
            const words = question.replace(/[?.,!]/g, '').split(' ').filter((word) => word.length > 4);
            return question.includes(normalized) || normalized.includes(question)
                || words.some((word) => normalized.includes(word));
        });

        if (foundFAQ) {
            this.addMessage(foundFAQ.answer, 'bot');
            return;
        }

        this.addMessage('Извините, я не нашел ответ на ваш вопрос. Давайте соединим вас со специалистом!', 'bot');
        window.setTimeout(() => {
            this.showMessengerModal();
        }, 1000);
    }

    addMessage(text, type) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${type}-message`;

        const contentDiv = document.createElement('div');
        contentDiv.className = 'message-content';
        contentDiv.textContent = text;

        messageDiv.appendChild(contentDiv);
        this.chatMessages.appendChild(messageDiv);
        this.chatMessages.scrollTop = this.chatMessages.scrollHeight;
    }

    showMessengerModal() {
        this.modal.classList.add('is-open');
    }

    hideMessengerModal() {
        this.modal.classList.remove('is-open');
    }

    redirectToMessenger(type) {
        const links = {
            telegram: 'https://t.me/yokogama_support',
            whatsapp: 'https://wa.me/74951234567',
            viber: 'viber://chat?number=%2B74951234567'
        };
        const url = links[type];
        if (url) {
            window.open(url, '_blank', 'noopener');
        }
        this.hideMessengerModal();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new ChatBot();
});
