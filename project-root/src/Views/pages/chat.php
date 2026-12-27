<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Чат-бот поддержки - Йокогама</title>
    <link href="/css/style.css" rel="stylesheet" type="text/css">
</head>

<body class="chat-page">
    <div class="chat-container">
        <div class="chat-header">
            <h3><img src="/img/icons/robot.svg" class="icon icon-invert" alt=""> Чат поддержки Йокогама</h3>
            <div class="status">
                <span class="status-dot"></span>
                <span class="status-text">Online</span>
            </div>
        </div>

        <div class="chat-messages" id="chatMessages">
            <div class="message bot-message">
                <div class="message-content">
                    <img src="/img/icons/japan-flag.svg" class="icon" alt="">
                    <strong>いらっしゃいませ!</strong><br>
                    Добро пожаловать в суши-бар "Йокогама"! Чем я могу вам помочь?
                </div>
            </div>
        </div>

        <div class="chat-input">
            <div class="quick-questions" id="quickQuestions"></div>
            <div class="input-container">
                <input type="text" id="userInput" placeholder="Введите ваш вопрос...">
                <button id="sendButton" type="button" aria-label="Отправить сообщение">
                    <img src="/img/icons/send.svg" class="icon icon-invert" alt="">
                </button>
            </div>
        </div>
    </div>

    <div class="modal" id="messengerModal">
        <div class="modal-content">
            <span class="close" id="closeModal">&times;</span>
            <img src="/img/icons/japanese-dolls.svg" class="icon" alt="">
            <h3>Соединение со специалистом</h3>
            <p>Выберите удобный способ связи:</p>
            <div class="messenger-buttons">
                <button class="messenger-btn telegram" type="button" data-messenger="telegram">
                    <img src="/img/icons/telegram.svg" class="icon icon-invert" alt="">
                    Telegram
                </button>
                <button class="messenger-btn whatsapp" type="button" data-messenger="whatsapp">
                    <img src="/img/icons/whatsapp.svg" class="icon icon-invert" alt="">
                    WhatsApp
                </button>
                <button class="messenger-btn viber" type="button" data-messenger="viber">
                    <img src="/img/icons/viber.svg" class="icon icon-invert" alt="">
                    Viber
                </button>
            </div>
        </div>
    </div>

    <script src="/js/chat.js"></script>
</body>

</html>
