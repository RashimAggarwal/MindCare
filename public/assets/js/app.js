const header = document.querySelector('.site-header');
const chatLauncher = document.querySelector('.chat-launcher');
const chatPanel = document.querySelector('#chatPanel');
const chatClose = document.querySelector('.chat-close');

window.addEventListener('scroll', () => {
    header?.classList.toggle('is-scrolled', window.scrollY > 12);
});

const setChatOpen = (open) => {
    if (!chatPanel || !chatLauncher) {
        return;
    }

    chatPanel.hidden = !open;
    chatLauncher.setAttribute('aria-expanded', String(open));
    document.body.classList.toggle('chat-is-open', open);
};

chatLauncher?.addEventListener('click', () => {
    setChatOpen(chatPanel?.hidden ?? true);
});

chatClose?.addEventListener('click', () => {
    setChatOpen(false);
});

document.querySelectorAll('.option input').forEach((input) => {
    input.addEventListener('change', () => {
        input.closest('.question-card')?.classList.add('answered');
    });
});

const chatForm = document.querySelector('#chatForm');

const localChatReply = (message) => {
    const text = message.toLowerCase();

    if (text.includes('sleep')) {
        return 'For sleep, keep a fixed bedtime, reduce screen time before bed, avoid late caffeine, and try a 10-minute calming routine.';
    }

    if (text.includes('stress') || text.includes('exam') || text.includes('study') || text.includes('work')) {
        return 'For stress, split tasks into small blocks, take short movement breaks, drink water, and talk to someone supportive before pressure becomes too heavy.';
    }

    if (text.includes('anxiety') || text.includes('panic') || text.includes('nervous')) {
        return 'For anxiety, try grounding: name 5 things you see, 4 you feel, 3 you hear, 2 you smell, and 1 you taste. Get professional support if it continues.';
    }

    if (text.includes('depress') || text.includes('sad') || text.includes('hopeless')) {
        return 'Low mood can feel heavy. Track sleep, appetite, energy, and interest. Please speak with a trusted person or mental health professional if it continues.';
    }

    if (text.includes('emergency') || text.includes('harm') || text.includes('suicide')) {
        return 'If there is immediate danger or risk of harm, contact local emergency services now or go to the nearest emergency department.';
    }

    if (text.includes('assessment') || text.includes('test') || text.includes('score')) {
        return 'You can take Depression, Anxiety, or Stress assessments. MindCare calculates your score and shows Minimal, Mild, Moderate, or Severe guidance.';
    }

    return 'I can help with stress, anxiety, sleep, depression, assessments, mood tracking, resources, and emergency support. Tell me what you are experiencing.';
};

const addChatMessage = (message, type) => {
    const messages = document.querySelector('#chatMessages');
    if (!messages) {
        return;
    }

    const bubble = document.createElement('div');
    bubble.className = `chat-bubble ${type}`;
    bubble.textContent = message;
    messages.appendChild(bubble);
    messages.scrollTop = messages.scrollHeight;
};

chatForm?.addEventListener('submit', async (event) => {
    event.preventDefault();
    const input = document.querySelector('#chatMessage');
    const token = chatForm.querySelector('input[name="_token"]')?.value;

    if (!input?.value.trim()) {
        return;
    }

    const userMessage = input.value.trim();
    addChatMessage(userMessage, 'user');
    input.value = '';

    try {
        const response = await fetch('/chatbot/reply', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ message: userMessage }),
        });

        if (!response.ok) {
            throw new Error('Chatbot request failed');
        }

        const data = await response.json();
        addChatMessage(data.reply || localChatReply(userMessage), 'bot');
    } catch (error) {
        addChatMessage(localChatReply(userMessage), 'bot');
    }
});
