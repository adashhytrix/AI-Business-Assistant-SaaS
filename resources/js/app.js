import './bootstrap';

const menuToggle = document.querySelector('.menu-toggle');
const mainNav = document.querySelector('.main-nav');

menuToggle?.addEventListener('click', () => {
    const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
    menuToggle.setAttribute('aria-expanded', String(!isOpen));
    menuToggle.setAttribute('aria-label', isOpen ? 'Open navigation' : 'Close navigation');
    mainNav?.classList.toggle('is-open', !isOpen);
});

mainNav?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
        mainNav.classList.remove('is-open');
        menuToggle?.setAttribute('aria-expanded', 'false');
        menuToggle?.setAttribute('aria-label', 'Open navigation');
    });
});

const chatForm = document.querySelector('#chat-form');
const chatInput = document.querySelector('#chat-entry');
const chatMessages = document.querySelector('#chat-messages');
const quickReplies = document.querySelector('#quick-replies');
const chatBusinessName = document.querySelector('#chat-business-name');
const chatBrandIcon = document.querySelector('#chat-brand-icon');
const demoTabs = document.querySelectorAll('[data-demo]');

const chatbotDemos = {
    shop: {
        name: 'Bloom & Wild',
        icon: 'b.',
        greeting: 'Hi there! 👋 I can help you find a product, check delivery details or get help with an order.',
        prompts: ['Find a product', 'Delivery info'],
        replies: [
            { terms: ['product', 'gift', 'flower', 'bouquet', 'available', 'stock'], text: 'Tell me what you’re looking for and I’ll help you find the right product.' },
            { terms: ['delivery', 'shipping', 'order', 'return'], text: 'I can help with delivery, order updates or returns using the shop’s own policies.' },
        ],
        fallback: 'I can help with products, delivery or an order. What would you like to know?',
    },
    restaurant: {
        name: 'Table & Thyme',
        icon: 't.',
        greeting: 'Welcome! 🍽️ I can help you explore the menu, ask about dietary options or plan a visit.',
        prompts: ['Explore the menu', 'Book a table'],
        replies: [
            { terms: ['menu', 'food', 'dish', 'vegetarian', 'vegan', 'allerg', 'diet'], text: 'Tell me what you enjoy or need to avoid and I’ll help you find a suitable menu option.' },
            { terms: ['book', 'table', 'reservation', 'reserve'], text: 'I can help you prepare a booking request. What date, time and party size should I include?' },
        ],
        fallback: 'I can help with menu questions, dietary options or booking a table. What do you need?',
    },
    coaching: {
        name: 'Northstar Coaching',
        icon: 'n.',
        greeting: 'Hello! 📚 I can help you explore courses, understand enrolment or find the right learning support.',
        prompts: ['Explore courses', 'How do I enrol?'],
        replies: [
            { terms: ['course', 'class', 'program', 'programme', 'subject', 'learn'], text: 'What are you hoping to learn? I can help you find the most relevant course information.' },
            { terms: ['enrol', 'enroll', 'join', 'admission', 'fee', 'price', 'cost'], text: 'I can guide you through enrolment details and fees provided by the coaching centre.' },
        ],
        fallback: 'I can help you explore courses, enrolment or learning support. What are you interested in?',
    },
    website: {
        name: 'Brightdesk Support',
        icon: 'b.',
        greeting: 'Hi! 👋 I can point you to the right service, answer a common question or help you contact the team.',
        prompts: ['What services do you offer?', 'Contact support'],
        replies: [
            { terms: ['service', 'offer', 'help', 'feature'], text: 'Tell me a little about what you need and I’ll point you to the most relevant service.' },
            { terms: ['contact', 'support', 'team', 'person', 'human'], text: 'I can direct you to the right team and help gather the details they need to follow up.' },
            { terms: ['price', 'pricing', 'cost', 'quote'], text: 'Share what you’re looking for and I’ll help you find the right pricing or quote information.' },
        ],
        fallback: 'I can help with services, common questions or finding the right person to contact.',
    },
};

let activeDemo = 'shop';

const addBotMessage = (message) => {
    if (!chatMessages) return;

    const reply = document.createElement('div');
    reply.className = 'bot-message';

    const avatar = document.createElement('span');
    avatar.className = 'bot-avatar';
    avatar.textContent = chatbotDemos[activeDemo].icon;

    const text = document.createElement('p');
    text.textContent = message;
    reply.append(avatar, text);
    chatMessages.append(reply);
};

const setActiveDemo = (demoName) => {
    const demo = chatbotDemos[demoName];
    if (!demo || !chatMessages || !quickReplies || !chatBusinessName || !chatBrandIcon) return;

    activeDemo = demoName;
    chatBusinessName.textContent = demo.name;
    chatBrandIcon.textContent = demo.icon;
    chatMessages.replaceChildren();

    const welcome = document.createElement('div');
    welcome.className = 'chat-date';
    welcome.textContent = 'SAMPLE CONVERSATION';
    chatMessages.append(welcome);
    addBotMessage(demo.greeting);

    quickReplies.replaceChildren();
    demo.prompts.forEach((prompt) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.dataset.message = prompt;
        button.textContent = prompt;
        quickReplies.append(button);
    });

    demoTabs.forEach((tab) => {
        const isSelected = tab.dataset.demo === demoName;
        tab.setAttribute('aria-pressed', String(isSelected));
    });
};

const getReply = (message) => {
    const question = message.toLowerCase();
    const demo = chatbotDemos[activeDemo];
    const matchedReply = demo.replies.find((reply) => reply.terms.some((term) => question.includes(term)));

    return matchedReply?.text ?? demo.fallback;
};

const addChatMessage = (message, className) => {
    const bubble = document.createElement('div');
    bubble.className = className;
    bubble.textContent = message;
    chatMessages?.append(bubble);
};

const sendChatMessage = (message) => {
    const trimmedMessage = message.trim();

    if (!trimmedMessage || !chatMessages) return;

    const reply = getReply(trimmedMessage);
    const currentDemo = activeDemo;
    addChatMessage(trimmedMessage, 'user-message');
    window.setTimeout(() => {
        if (activeDemo !== currentDemo) return;

        addBotMessage(reply);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }, 350);
};

chatForm?.addEventListener('submit', (event) => {
    event.preventDefault();
    sendChatMessage(chatInput?.value ?? '');
    if (chatInput) chatInput.value = '';
});

quickReplies?.addEventListener('click', (event) => {
    const button = event.target.closest('button[data-message]');
    if (button) sendChatMessage(button.dataset.message ?? '');
});

demoTabs.forEach((tab) => {
    tab.addEventListener('click', () => setActiveDemo(tab.dataset.demo));
});

setActiveDemo(activeDemo);
