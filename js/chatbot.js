/**
 * CROCHET BLOOMS — FAQ CHATBOT
 * Self-contained floating chat widget with hardcoded FAQs
 */

(function () {
    // ── FAQ DATA ─────────────────────────────────────────────────────
    const FAQS = [
        {
            category: 'Shipping',
            icon: 'bi-truck',
            items: [
                {
                    q: 'How much does shipping cost?',
                    a: 'Standard shipping is ₱50 within Davao City. For other areas in Mindanao it\'s ₱100, and ₱150 for Luzon and Visayas.'
                },
                {
                    q: 'How long does delivery take?',
                    a: 'Within Davao City: 1–3 business days. Mindanao: 3–5 business days. Luzon/Visayas: 5–7 business days.'
                },
                {
                    q: 'Do you ship nationwide?',
                    a: 'Yes! We ship to all regions in the Philippines via trusted couriers.'
                }
            ]
        },
        {
            category: 'Payment',
            icon: 'bi-credit-card',
            items: [
                {
                    q: 'What payment methods do you accept?',
                    a: 'We accept GCash, Maya, and Bank Transfer (BDO/BPI). Simply upload your payment proof after checkout.'
                },
                {
                    q: 'Is Cash on Delivery available?',
                    a: 'COD is currently available for orders within Davao City only. Select "Cash on Delivery" at checkout.'
                },
                {
                    q: 'When will my payment be confirmed?',
                    a: 'Payment verification takes 1–24 hours on business days. You\'ll receive a confirmation once verified.'
                }
            ]
        },
        {
            category: 'Orders',
            icon: 'bi-bag',
            items: [
                {
                    q: 'How do I track my order?',
                    a: 'Go to My Orders from your profile. Each order shows its current status: Pending → Processing → Shipped → Delivered.'
                },
                {
                    q: 'Can I cancel my order?',
                    a: 'Orders can be cancelled while they are in "Pending" status. Once processing begins, cancellation is no longer possible. Contact us immediately if needed.'
                },
                {
                    q: 'What if I receive a damaged item?',
                    a: 'Take a photo immediately and message us on Facebook or email vani.hp@gmail.com within 48 hours. We\'ll arrange a replacement or refund.'
                }
            ]
        },
        {
            category: 'Products',
            icon: 'bi-flower1',
            items: [
                {
                    q: 'Are your products handmade?',
                    a: 'Yes! Every bloom is hand-crocheted with love using premium yarn. Each piece is unique and made to order.'
                },
                {
                    q: 'Can I request a custom order?',
                    a: 'Absolutely! Message us on Facebook or email vani.hp@gmail.com with your desired colors, size, and design. Custom orders take 5–10 business days.'
                },
                {
                    q: 'Do you offer gift wrapping?',
                    a: 'Yes! Add a note in the order remarks at checkout and we\'ll wrap your blooms beautifully at no extra charge.'
                }
            ]
        },
        {
            category: 'Returns',
            icon: 'bi-arrow-counterclockwise',
            items: [
                {
                    q: 'What is your return policy?',
                    a: 'We accept returns within 7 days of delivery for items that are damaged or defective. Items must be unused and in original condition.'
                },
                {
                    q: 'How do I request a refund?',
                    a: 'Email vani.hp@gmail.com with your order number and photos of the issue. Refunds are processed within 3–5 business days after approval.'
                }
            ]
        }
    ];

    // ── INJECT CSS ────────────────────────────────────────────────────
    const style = document.createElement('style');
    style.textContent = `
    /* ── CHATBOT WIDGET ── */
    #cbChatBtn {
        position: fixed;
        bottom: 28px;
        right: 28px;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: linear-gradient(135deg, #9B5E2A, #C4895A);
        color: #fff;
        border: none;
        cursor: pointer;
        font-size: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 18px rgba(92,51,23,0.35);
        z-index: 9999;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    #cbChatBtn:hover { transform: scale(1.08); box-shadow: 0 6px 24px rgba(92,51,23,0.45); }

    #cbChatPanel {
        position: fixed;
        bottom: 96px;
        right: 28px;
        width: 340px;
        max-height: 520px;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 8px 40px rgba(92,51,23,0.22);
        display: flex;
        flex-direction: column;
        z-index: 9998;
        overflow: hidden;
        transform: translateY(20px) scale(0.96);
        opacity: 0;
        pointer-events: none;
        transition: transform 0.25s ease, opacity 0.25s ease;
    }
    #cbChatPanel.open {
        transform: translateY(0) scale(1);
        opacity: 1;
        pointer-events: auto;
    }

    .cb-panel-header {
        background: linear-gradient(135deg, #5C3317, #9B5E2A);
        color: #fff;
        padding: 16px 18px 14px;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }
    .cb-panel-header .cb-avatar {
        width: 38px; height: 38px;
        background: rgba(255,255,255,0.18);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 18px;
    }
    .cb-panel-header h6 { margin: 0; font-size: 15px; font-weight: 700; }
    .cb-panel-header p  { margin: 0; font-size: 12px; opacity: 0.82; }
    .cb-close-btn {
        margin-left: auto;
        background: none; border: none; color: #fff;
        font-size: 20px; cursor: pointer; opacity: 0.8; line-height: 1;
        padding: 0 2px;
    }
    .cb-close-btn:hover { opacity: 1; }

    .cb-body {
        flex: 1;
        overflow-y: auto;
        padding: 14px 14px 10px;
    }

    .cb-intro {
        background: #FDF6EE;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 13px;
        color: #5C3317;
        margin-bottom: 14px;
        line-height: 1.5;
    }

    .cb-category {
        margin-bottom: 10px;
        border: 1px solid #F5EBD8;
        border-radius: 10px;
        overflow: hidden;
    }
    .cb-cat-header {
        width: 100%;
        background: #FDF6EE;
        border: none;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        color: #5C3317;
        text-align: left;
        transition: background 0.15s;
    }
    .cb-cat-header:hover { background: #F5EBD8; }
    .cb-cat-header i { font-size: 15px; color: #9B5E2A; }
    .cb-cat-header .cb-cat-arrow {
        margin-left: auto;
        font-size: 13px;
        transition: transform 0.2s;
        color: #C4895A;
    }
    .cb-cat-header.open .cb-cat-arrow { transform: rotate(180deg); }

    .cb-items { display: none; }
    .cb-items.open { display: block; }

    .cb-item {
        border-top: 1px solid #F5EBD8;
    }
    .cb-q-btn {
        width: 100%;
        background: none;
        border: none;
        padding: 10px 14px;
        text-align: left;
        font-size: 13px;
        color: #5C3317;
        cursor: pointer;
        display: flex;
        align-items: flex-start;
        gap: 8px;
        line-height: 1.4;
        transition: background 0.15s;
    }
    .cb-q-btn:before {
        content: '?';
        flex-shrink: 0;
        width: 18px; height: 18px;
        border-radius: 50%;
        background: #F5C27A;
        color: #5C3317;
        font-size: 11px;
        font-weight: 700;
        display: flex; align-items: center; justify-content: center;
        margin-top: 1px;
    }
    .cb-q-btn:hover { background: #FDF6EE; }
    .cb-answer {
        display: none;
        background: #FDF6EE;
        padding: 10px 14px 12px 40px;
        font-size: 13px;
        color: #7B4A22;
        line-height: 1.55;
    }
    .cb-answer.open { display: block; }

    .cb-footer-contact {
        padding: 12px 14px;
        border-top: 1px solid #F5EBD8;
        font-size: 12px;
        color: #9B7355;
        text-align: center;
        flex-shrink: 0;
    }
    .cb-footer-contact a { color: #9B5E2A; text-decoration: none; }
    .cb-footer-contact a:hover { text-decoration: underline; }

    @media (max-width: 400px) {
        #cbChatPanel { width: calc(100vw - 40px); right: 20px; bottom: 88px; }
    }
    `;
    document.head.appendChild(style);

    // ── INJECT HTML ───────────────────────────────────────────────────
    function buildHTML() {
        const categoriesHTML = FAQS.map(cat => `
            <div class="cb-category">
                <button class="cb-cat-header" onclick="cbToggleCategory(this)">
                    <i class="bi ${cat.icon}"></i>
                    ${cat.category}
                    <i class="bi bi-chevron-down cb-cat-arrow"></i>
                </button>
                <div class="cb-items">
                    ${cat.items.map(item => `
                        <div class="cb-item">
                            <button class="cb-q-btn" onclick="cbToggleAnswer(this)">${item.q}</button>
                            <div class="cb-answer">${item.a}</div>
                        </div>
                    `).join('')}
                </div>
            </div>
        `).join('');

        return `
        <button id="cbChatBtn" onclick="cbTogglePanel()" title="FAQ / Help">
            <i class="bi bi-chat-dots-fill"></i>
        </button>

        <div id="cbChatPanel">
            <div class="cb-panel-header">
                <div class="cb-avatar"><i class="bi bi-flower1"></i></div>
                <div>
                    <h6>Crochet Blooms Help</h6>
                    <p>Frequently Asked Questions</p>
                </div>
                <button class="cb-close-btn" onclick="cbTogglePanel()" title="Close">&times;</button>
            </div>
            <div class="cb-body">
                <div class="cb-intro">
                    👋 Hi there! Browse the topics below to find quick answers, or contact us directly.
                </div>
                ${categoriesHTML}
            </div>
            <div class="cb-footer-contact">
                Still need help? <a href="mailto:vani.hp@gmail.com">Email us</a> or message us on
                <a href="https://www.facebook.com" target="_blank">Facebook</a>
            </div>
        </div>`;
    }

    // ── INIT ──────────────────────────────────────────────────────────
    function init() {
        const wrap = document.createElement('div');
        wrap.innerHTML = buildHTML();
        document.body.appendChild(wrap);
    }

    // ── TOGGLE FUNCTIONS (global so onclick attrs work) ───────────────
    window.cbTogglePanel = function () {
        document.getElementById('cbChatPanel').classList.toggle('open');
    };

    window.cbToggleCategory = function (btn) {
        btn.classList.toggle('open');
        btn.nextElementSibling.classList.toggle('open');
    };

    window.cbToggleAnswer = function (btn) {
        const answer = btn.nextElementSibling;
        const wasOpen = answer.classList.contains('open');
        // Close all open answers in the same category
        const category = btn.closest('.cb-items');
        category.querySelectorAll('.cb-answer.open').forEach(a => a.classList.remove('open'));
        if (!wasOpen) answer.classList.add('open');
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
