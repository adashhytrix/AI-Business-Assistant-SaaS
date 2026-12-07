<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f8f4">
    <meta name="description" content="Helpful AI chatbots for shops, restaurants, coaching centres and growing websites. Meet your customers, answer faster and grow around the clock.">
    <title>AI Chatbot Development — Your next great conversation starts here</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="announcement">
        <span class="announcement-dot"></span>
        Good conversations make great businesses. <a href="#services">Find your chatbot →</a>
    </div>

    <header class="site-header">
        <a class="brand" href="#" aria-label="Brightdesk home">
            <span class="brand-mark" aria-hidden="true"><span></span><span></span><span></span><span></span></span>
            <span>brightdesk<span class="brand-period">.</span></span>
        </a>
        <button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false">
            <span></span><span></span>
        </button>
        <nav class="main-nav" aria-label="Main navigation">
            <a href="#services">What we build</a>
            <a href="#how-it-works">How it works</a>
            <a href="#about">Why Brightdesk</a>
            <a href="{{ route('plans') }}">Plans</a>
        </nav>
        <div class="header-actions">
            <a class="text-link header-login" href="{{ route('login') }}">Sign in</a>
            <a class="button button-dark header-cta" href="{{ route('register') }}">Get started <span aria-hidden="true">↗</span></a>
        </div>
    </header>

    <main>
        <section class="hero section-wrap">
            <div class="hero-copy">
                <div class="eyebrow"><span class="eyebrow-spark">✳</span> AI that feels a little more human</div>
                <h1>Make every<br>hello <span class="headline-accent">count.</span></h1>
                <p class="hero-description">Thoughtful AI chatbots that welcome customers, answer the little things and help your business keep moving — even when you’re off the clock.</p>
                <div class="hero-actions">
                    <a class="button button-blue" href="{{ route('register') }}">Create your workspace <span aria-hidden="true">↗</span></a>
                    <a class="text-link" href="#demo"><span class="play-icon" aria-hidden="true">▶</span> See a chatbot in action</a>
                </div>
                <div class="hero-note">
                    <div class="avatar-stack" aria-hidden="true"><span>J</span><span>M</span><span>A</span><span>+</span></div>
                    <p><strong>Made for people,</strong> powered by AI.<br><span>Built around the way you work.</span></p>
                </div>
            </div>

            <div class="hero-art" id="demo">
                <div class="art-orbit orbit-one"></div>
                <div class="art-orbit orbit-two"></div>
                <div class="art-spark spark-one">✳</div>
                <div class="art-spark spark-two">✦</div>
                <div class="art-note note-top"><span class="note-icon note-icon-green">↗</span><span><strong>Always on</strong><small>Even after closing time</small></span></div>
                <div class="chat-window">
                    <div class="chat-topbar">
                        <div class="chat-brand"><span class="chat-brand-icon" id="chat-brand-icon">b.</span><span><strong id="chat-business-name">Bloom &amp; Wild</strong><small><i></i> Sample chatbot preview</small></span></div>
                        <button class="chat-more" aria-label="Chat options">•••</button>
                    </div>
                    <div class="demo-tabs" role="group" aria-label="Choose a chatbot demo">
                        <button type="button" aria-pressed="true" data-demo="shop">Shop</button>
                        <button type="button" aria-pressed="false" data-demo="restaurant">Restaurant</button>
                        <button type="button" aria-pressed="false" data-demo="coaching">Coaching</button>
                        <button type="button" aria-pressed="false" data-demo="website">Website</button>
                    </div>
                    <div class="chat-messages" id="chat-messages" aria-live="polite"></div>
                    <div class="quick-replies" id="quick-replies"></div>
                    <form class="chat-input" id="chat-form">
                        <label class="sr-only" for="chat-entry">Type your message</label>
                        <input id="chat-entry" type="text" placeholder="Ask me anything..." autocomplete="off">
                        <button type="submit" aria-label="Send message">↑</button>
                    </form>
                    <div class="chat-powered">Sample replies · A little help from <strong>brightdesk</strong></div>
                </div>
                <div class="art-note note-bottom"><span class="note-icon note-icon-blue">✳</span><span><strong>More time for you</strong><small>We’ll handle the FAQs</small></span></div>
            </div>
        </section>

        <section class="proof-bar" aria-label="Our approach">
            <div class="proof-item"><span class="proof-check">✓</span><span>Made for your business</span></div>
            <div class="proof-item"><span class="proof-check">✓</span><span>Easy to get started</span></div>
            <div class="proof-item"><span class="proof-check">✓</span><span>Here for your customers, 24/7</span></div>
        </section>

        <section class="services section-wrap" id="services">
            <div class="section-heading">
                <div>
                    <div class="eyebrow">A good fit for your kind of business</div>
                    <h2>Small talk. <span>Big possibilities.</span></h2>
                </div>
                <p>Every business has its own rhythm. We build chatbots that know yours — and make every customer feel right at home.</p>
            </div>
            <div class="service-grid">
                <article class="service-card card-shop">
                    <div class="service-icon">✿</div>
                    <div class="service-label">01 / ONLINE &amp; LOCAL</div>
                    <h3>Shops &amp; stores</h3>
                    <p>Help shoppers find the right thing, check an order or get a quick answer — without the wait.</p>
                    <a href="#contact" class="card-link">Help me sell smarter <span>↗</span></a>
                    <div class="mini-window shop-window"><span class="mini-window-dot"></span><span class="mini-window-dot"></span><span class="mini-window-dot"></span><div class="product-mini"><span>🪴</span><span>🎁</span><span>🧴</span></div></div>
                </article>
                <article class="service-card card-food">
                    <div class="service-icon">☻</div>
                    <div class="service-label">02 / FOOD &amp; HOSPITALITY</div>
                    <h3>Restaurants &amp; cafés</h3>
                    <p>Share today’s menu, answer dietary questions and make booking a table feel effortless.</p>
                    <a href="#contact" class="card-link">Make service smoother <span>↗</span></a>
                    <div class="mini-window food-window"><span class="menu-line"></span><span class="menu-line short"></span><div class="food-plate">🍜</div></div>
                </article>
                <article class="service-card card-learn">
                    <div class="service-icon">✎</div>
                    <div class="service-label">03 / LEARNING &amp; GROWTH</div>
                    <h3>Coaching &amp; education</h3>
                    <p>Guide new students to the right course and give learners support when they need it.</p>
                    <a href="#contact" class="card-link">Support more learners <span>↗</span></a>
                    <div class="mini-window learn-window"><div class="learn-book">A</div><span class="learn-mark">✓ ✓ ✓</span></div>
                </article>
                <article class="service-card card-web">
                    <div class="service-icon">⌘</div>
                    <div class="service-label">04 / YOUR CORNER OF THE WEB</div>
                    <h3>Websites &amp; services</h3>
                    <p>Turn “just looking” into a friendly conversation that helps visitors take the next step.</p>
                    <a href="#contact" class="card-link">Make my website work harder <span>↗</span></a>
                    <div class="mini-window web-window"><span class="web-block"></span><span class="web-block"></span><span class="web-block"></span><span class="web-chat">Hi there!<br>How can I help? <i>↗</i></span></div>
                </article>
            </div>
        </section>

        <section class="about-section" id="about">
            <div class="about-inner section-wrap">
                <div class="about-visual">
                    <div class="about-blob"></div>
                    <div class="about-card about-card-main"><span class="about-card-stars">✳ ✳ ✳</span><strong>Good service<br>doesn’t need<br>to clock out.</strong><span class="about-card-mark">b.</span></div>
                    <div class="about-floating"><span>💬</span><span><strong>Got an answer!</strong><small>Just when I needed it.</small></span></div>
                </div>
                <div class="about-copy">
                    <div class="eyebrow">More than a chatbot</div>
                    <h2>Your business,<br>with a <span>brighter</span><br>sidekick.</h2>
                    <p>We’re not here to make your business sound like a robot. We help you show up with the same warmth and know-how your customers already love — just a little faster.</p>
                    <ul class="benefit-list">
                        <li><span>✓</span><div><strong>Feels like you</strong><small>Your voice, your info, your way of doing things.</small></div></li>
                        <li><span>✓</span><div><strong>Ready when they are</strong><small>Helpful answers, even on your busiest days.</small></div></li>
                        <li><span>✓</span><div><strong>Easy to grow with</strong><small>Start simple. Add more as your business grows.</small></div></li>
                    </ul>
                    <a class="text-link about-link" href="#contact">A little more about us <span>↗</span></a>
                </div>
            </div>
        </section>

        <section class="steps section-wrap" id="how-it-works">
            <div class="steps-heading">
                <div class="eyebrow">No tech wizardry required</div>
                <h2>From “what if?” to <span>“there it is.”</span></h2>
                <p>Good things happen when getting started is simple.</p>
            </div>
            <div class="steps-grid">
                <article class="step"><div class="step-number">01</div><div class="step-icon">☕</div><h3>Tell us your story</h3><p>We’ll learn about your customers, your business and the questions you get every day.</p></article>
                <article class="step"><div class="step-number">02</div><div class="step-icon">✳</div><h3>We make it yours</h3><p>We shape your chatbot around your voice, your knowledge and the tools you already use.</p></article>
                <article class="step"><div class="step-number">03</div><div class="step-icon">↗</div><h3>Say hello to more</h3><p>Go live on your site and let your new sidekick take care of the little things.</p></article>
            </div>
        </section>

        <section class="contact-section section-wrap" id="contact">
            <div class="contact-card">
                <div class="contact-spark contact-spark-one">✳</div>
                <div class="contact-spark contact-spark-two">✦</div>
                <div class="contact-copy">
                    <div class="eyebrow eyebrow-light">Let’s make something helpful</div>
                    <h2>Your next great<br>conversation starts here.</h2>
                    <p>Tell us a little about your business. We’ll bring the ideas (and the good questions).</p>
                    <a class="button button-white" href="{{ route('register') }}">Start managing your leads <span aria-hidden="true">↗</span></a>
                </div>
                <div class="contact-art" aria-hidden="true"><div class="contact-speech speech-one">Can you help me?</div><div class="contact-speech speech-two">Of course! <span>✳</span></div><div class="contact-star">✳</div><div class="contact-smile">☺</div></div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <a class="brand" href="#" aria-label="Brightdesk home"><span class="brand-mark" aria-hidden="true"><span></span><span></span><span></span><span></span></span><span>brightdesk<span class="brand-period">.</span></span></a>
        <p>Better conversations, brighter business.</p>
        <span class="footer-copy">© {{ date('Y') }} Brightdesk. Made for humans.</span>
    </footer>
</body>
</html>
