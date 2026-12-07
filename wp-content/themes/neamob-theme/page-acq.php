<?php
/**
 * Template Name: Acquisition (Admin)
 * Paid acquisition landing. Administrators only.
 *
 * Desktop geometry: Figma 7405:21369, 1512 / container 1200.
 * Mobile frame: 7539:21948. Copy: Acquisition Page Copy Doc, 27 Nov 2026.
 *
 * @package Neamob_Theme
 */

get_header();

$uri = get_template_directory_uri();
$media = $uri . '/assets/acq/';
$cases = $uri . '/assets/images/bi-dashboards/';

$video = static function (string $file, string $poster, string $class, array $extra = []) use ($media): void {
    $attrs = '';
    foreach ($extra as $key => $value) {
        if ($value === true) {
            $attrs .= ' ' . $key;
        } elseif ($value !== false && $value !== null) {
            $attrs .= ' ' . $key . '="' . esc_attr((string) $value) . '"';
        }
    }
    echo '<video class="' . esc_attr($class) . '" poster="' . esc_url($media . $poster) . '" muted loop playsinline preload="metadata" data-acq-motion' . $attrs . '>';
    echo '<source src="' . esc_url($media . $file) . '" type="video/mp4">';
    echo '</video>';
};

$faqs = [
    [
        'q' => 'What do I get from the free audit?',
        'a' => 'A written fix list: where spend goes without bringing revenue, what your tracking misses, and what to fix first.',
    ],
    [
        'q' => 'Is the audit really free?',
        'a' => 'Yes. No commitment. The fix list is yours to keep, whether you work with us or not.',
    ],
    [
        'q' => 'Is there a minimum ad budget?',
        'a' => 'No. We’ll advise on the budget that makes sense for your goals, then work to get the best results from it.',
    ],
    [
        'q' => 'How long is the contract?',
        'a' => 'One month. We’d rather keep you with results than with a long contract.',
    ],
    [
        'q' => 'What account access do you need?',
        'a' => 'That depends on the platforms we’ll run your ads on. We’ll go through it together in our first meeting.',
    ],
    [
        'q' => 'How much does it cost after the audit?',
        'a' => 'It depends on what your business needs and which services we take on. Once we know both, we’ll put together a price that fits.',
    ],
    [
        'q' => 'Which industries do you work with?',
        'a' => 'Healthcare and treatment centers, real estate developers, construction and home services, multi-location businesses, e-commerce brands on Shopify and Amazon, and subscription apps on iOS, Android and web.',
    ],
    [
        'q' => 'Which ad platforms do you run?',
        'a' => 'Google Ads, Meta, TikTok, Microsoft Ads, Amazon Ads, Apple Search Ads and X.',
    ],
];

$proof = [
    [
        'name' => 'Canadian Centre for Addictions',
        'accent' => '+468%',
        'metric' => 'monthly qualified leads',
        'text' => 'Tracking qualified leads, not raw leads, changed where the budget went.',
        'image' => 'lead-case.png',
        'alt' => 'Canadian Centre for Addictions building',
        'url' => '/case-study/ccfa-digital-marketing/',
    ],
    [
        'name' => 'Sensibo',
        'accent' => '3.4x',
        'metric' => 'profit in the first year',
        'text' => 'E-commerce analytics everyone trusted meant faster budget moves and less wasted spend.',
        'image' => 'ecommerce-case.png',
        'alt' => 'Sensibo ad',
        'url' => '/case-study/sensibo-performance-marketing/',
    ],
    [
        'name' => 'Recapp',
        'accent' => '+194%',
        'metric' => 'monthly installs',
        'text' => 'Creative and media built around installs that stay, for a sports app on iOS and Android.',
        'image' => 'apps-case.png',
        'alt' => 'Recapp key visual',
        'url' => '/case-study/recapp-app-promotion-from-zero/',
    ],
];

$goals = [
    [
        'label' => 'Qualified leads',
        'title' => 'Leads your sales team actually wants',
        'text' => 'We optimize for qualified leads, not form fills. Calls, forms and CRM stages flow into one dashboard, so budget follows the leads your team rates highest. Calls, forms and booked appointments.',
        'pills' => ['Cost per qualified lead', 'Qualification rate', 'Cost per customer'],
        'file' => 'leads.mp4',
        'poster' => 'leads-poster.jpg',
        'alt' => 'Grey spheres stay on the plate, blue ones drop through',
    ],
    [
        'label' => 'Online sales',
        'title' => 'Sales that leave a profit after ad spend',
        'text' => 'We optimize for profit, not platform ROAS. Your store, GA4 and every ad account sit in one view, with each order counted once. Shopify, Amazon and your own store.',
        'pills' => ['Blended ROAS', 'Profit after ad spend', 'Customer acquisition cost'],
        'file' => 'sales.mp4',
        'poster' => 'sales-poster.jpg',
        'alt' => 'Seesaw tipping toward blue spheres',
    ],
    [
        'label' => 'App installs',
        'title' => 'Installs that turn into active users',
        'text' => 'We optimize for users who stay and pay. CPI, retention and subscriptions by channel, with creative built for each platform.',
        'pills' => ['Cost per install', 'Day 7 retention', 'Cost per subscriber'],
        'file' => 'installs.mp4',
        'poster' => 'installs-poster.jpg',
        'alt' => 'One blue sphere on the top step',
    ],
];
?>
<main class="acq bi-dash">
    <section class="acq-pin" data-acq-pin>
        <div class="acq-pin__sticky" data-acq-sticky>
            <header class="acq-top" data-acq-fade>
                <div class="container acq-top__inner">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="acq-top__logo" rel="home">
                        <img src="<?php echo esc_url($uri . '/assets/icons/logo.svg'); ?>" alt="<?php bloginfo('name'); ?>" width="169" height="33">
                    </a>
                    <a href="#audit-form" class="btn-updated btn-updated--primary" data-open-audit-form>
                        <span class="btn-updated__dot" aria-hidden="true"></span>
                        <span class="btn-updated__label">Book a Free Audit</span>
                    </a>
                </div>
            </header>

            <div class="acq-hero">
                <div class="container">
                    <h1 class="acq-hero__title" data-acq-fade><span class="acq-hero__line">Likes don’t pay the bills.</span><span class="acq-hero__line acq-hero__line--second"><span class="acq-hero__accent">Revenue</span> does.</span></h1>
                    <div class="acq-hero__row">
                        <div class="acq-hero__slot" data-acq-slot>
                            <?php $video('hero.mp4', 'hero-poster.jpg', 'acq-hero__video', ['autoplay' => true, 'data-acq-video' => true]); ?>
                        </div>
                        <div class="acq-hero__copy" data-acq-fade>
                            <p class="acq-hero__lead">We plan, create and run your ads, then track every lead, sale and install back to the spend that brought it.</p>
                            <div class="acq-hero__cta">
                                <a href="#audit-form" class="btn-updated btn-updated--primary" data-open-audit-form>
                                    <span class="btn-updated__dot" aria-hidden="true"></span>
                                    <span class="btn-updated__label">Book a Free Audit</span>
                                </a>
                                <a class="acq-hero__jump" href="#ad-audit">See what we look at</a>
                            </div>
                            <p class="acq-hero__scroll">(Scroll)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bi-dash-section acq-overview">
        <div class="container">
            <div class="bi-dash-section__intro">
                <div class="bi-dash-section__label-col">
                    <p class="bi-dash-section__eyebrow">Overview</p>
                </div>
                <div class="bi-dash-section__body-col">
                    <h2 class="bi-dash-section__title">What performance marketing should do for you</h2>
                    <div class="bi-dash-section__prose">
                        <p>Performance marketing is advertising you pay for to get a measurable result: a qualified lead, a sale or an app install. Done well, every dollar of ad spend can be traced to what it brought back.</p>
                        <p>In practice, most businesses get something else. One agency runs the ads, another makes the creative, and the reports come straight from Google, Meta and TikTok, each claiming the same sale. Reach and clicks go up, and nobody can say which spend actually paid off.</p>
                        <p>NeaMob puts strategy, creative, media and data in one team, and runs your ads with three goals in mind:</p>
                    </div>
                </div>
            </div>
            <div class="bi-dash-cards bi-dash-cards--3">
                <article class="bi-dash-card">
                    <span class="bi-dash-card__num">01</span>
                    <h3 class="bi-dash-card__title">Revenue, not reach</h3>
                    <p class="bi-dash-card__text">We optimize for the number that pays your bills: qualified leads, profit after ad spend or installs that stay. Likes, impressions and clicks are a means, not the result.</p>
                </article>
                <article class="bi-dash-card">
                    <span class="bi-dash-card__num">02</span>
                    <h3 class="bi-dash-card__title">One set of numbers</h3>
                    <p class="bi-dash-card__text">Every lead, sale and install is matched to the spend that brought it and counted once, in a dashboard your marketing, sales and finance teams read the same way.</p>
                </article>
                <article class="bi-dash-card">
                    <span class="bi-dash-card__num">03</span>
                    <h3 class="bi-dash-card__title">Ads made to sell</h3>
                    <p class="bi-dash-card__text">Creative is planned around your goal and tested against it. The ads that bring revenue get the budget, and the rest get replaced.</p>
                </article>
            </div>
            <p class="acq-overview__note">It starts with a free performance audit of your accounts, with a written fix list ranked by impact.</p>
        </div>
    </section>

    <section class="bi-dash-section bi-dash-section--white acq-proof">
        <div class="container">
            <div class="bi-dash-section__intro">
                <div class="bi-dash-section__label-col">
                    <p class="bi-dash-section__eyebrow">Featured results</p>
                </div>
                <div class="bi-dash-section__body-col">
                    <h2 class="bi-dash-section__title">Results our clients report on</h2>
                    <p class="bi-dash-section__lead">Measured in their own dashboards, against the number that pays their bills.</p>
                </div>
            </div>
            <div class="acq-proof__grid">
                <?php foreach ($proof as $item) : ?>
                    <article class="acq-proof__card">
                        <img src="<?php echo esc_url($cases . $item['image']); ?>" alt="<?php echo esc_attr($item['alt']); ?>" width="360" height="360" loading="lazy" decoding="async">
                        <p class="acq-proof__name"><?php echo esc_html($item['name']); ?></p>
                        <h3 class="acq-proof__metric"><span><?php echo esc_html($item['accent']); ?></span> <?php echo esc_html($item['metric']); ?></h3>
                        <p class="acq-proof__text"><?php echo esc_html($item['text']); ?></p>
                        <a class="acq-proof__link" href="<?php echo esc_url(home_url($item['url'])); ?>">Read the case study</a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="bi-dash-section acq-audit" id="ad-audit">
        <div class="container">
            <div class="bi-dash-section__intro">
                <div class="bi-dash-section__label-col">
                    <p class="bi-dash-section__eyebrow">Ad audit</p>
                </div>
                <div class="bi-dash-section__body-col">
                    <h2 class="bi-dash-section__title">What a performance audit shows you</h2>
                    <div class="bi-dash-section__prose">
                        <p>A performance audit is a close look at where your marketing money goes and what it brings back. It goes further than an ad audit: we look at the whole picture, from business results and paid and organic channels to tracking, campaigns, audiences, creative and your website. Most accounts don’t fail because of one big mistake. They leak: a conversion counted twice, a campaign bidding on the wrong audience, a landing page that loses half its visitors, creative that stopped working months ago. Each one looks small in a platform report. Together they decide whether your marketing makes money.</p>
                        <p>Our free performance audit covers five areas:</p>
                    </div>
                </div>
            </div>

            <div class="bi-dash-cards bi-dash-cards--2 acq-audit__pair">
                <article class="bi-dash-card">
                    <span class="bi-dash-card__num">01</span>
                    <h3 class="bi-dash-card__title">Overall performance</h3>
                    <p class="bi-dash-card__text">How your results have moved over the past years: blended performance, the split between paid and organic, results by platform, seasonality, and your best periods and what drove them.</p>
                </article>
                <article class="bi-dash-card">
                    <span class="bi-dash-card__num">02</span>
                    <h3 class="bi-dash-card__title">Tracking</h3>
                    <p class="bi-dash-card__text">Whether events fire correctly and without duplicates, whether the numbers match your source of truth (CRM, store or app data), and whether your CRM receives all the session data it needs, UTM parameters included, for deeper analysis.</p>
                </article>
            </div>
            <div class="bi-dash-cards bi-dash-cards--3 acq-audit__trio">
                <article class="bi-dash-card">
                    <span class="bi-dash-card__num">03</span>
                    <h3 class="bi-dash-card__title">Campaign setup</h3>
                    <p class="bi-dash-card__text">Structure, bidding, audiences and budget split across Google, Meta, TikTok and the other platforms you run.</p>
                </article>
                <article class="bi-dash-card">
                    <span class="bi-dash-card__num">04</span>
                    <h3 class="bi-dash-card__title">Creative</h3>
                    <p class="bi-dash-card__text">Which ads still pull their weight, which are worn out, and what to test next.</p>
                </article>
                <article class="bi-dash-card">
                    <span class="bi-dash-card__num">05</span>
                    <h3 class="bi-dash-card__title">Website and landing pages</h3>
                    <p class="bi-dash-card__text">Where visitors drop off between the click and the conversion.</p>
                </article>
            </div>

            <div class="acq-audit__wave">
                <?php $video('audit.mp4', 'audit-poster.jpg', 'acq-audit__video', ['autoplay' => true]); ?>
            </div>

            <div class="bi-dash-section__intro acq-audit__close">
                <div class="bi-dash-section__label-col"></div>
                <div class="bi-dash-section__body-col">
                    <div class="bi-dash-section__prose">
                        <p>Depending on your business, we add other areas, such as CRM setup, lead scoring, or results by product or country.</p>
                        <p>A strategist runs the audit and checks the platform numbers against your real sales, calls and orders.</p>
                        <p>You get a written fix list, ranked by impact, so you know what to change first. It’s yours to keep, whether you work with us or not.</p>
                    </div>
                    <a href="#audit-form" class="btn-updated btn-updated--primary" data-open-audit-form>
                        <span class="btn-updated__dot" aria-hidden="true"></span>
                        <span class="btn-updated__label">Book a Free Audit</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="bi-dash-section bi-dash-section--white acq-goals">
        <div class="container">
            <div class="bi-dash-section__intro">
                <div class="bi-dash-section__label-col">
                    <p class="bi-dash-section__eyebrow">Goal picker</p>
                </div>
                <div class="bi-dash-section__body-col">
                    <h2 class="bi-dash-section__title">What should your ads bring in?</h2>
                    <p class="bi-dash-section__lead">Pick one. We set up campaigns, creative and reporting around that number.</p>
                </div>
            </div>
            <div class="acq-goals__list">
                <?php foreach ($goals as $goal) : ?>
                    <article class="acq-goals__card">
                        <div class="acq-goals__copy">
                            <p class="acq-goals__label"><?php echo esc_html($goal['label']); ?></p>
                            <h3 class="acq-goals__title"><?php echo esc_html($goal['title']); ?></h3>
                            <p class="acq-goals__text"><?php echo esc_html($goal['text']); ?></p>
                            <p class="acq-goals__for">We optimize for:</p>
                            <ul class="acq-goals__pills">
                                <?php foreach ($goal['pills'] as $pill) : ?>
                                    <li><?php echo esc_html($pill); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="acq-goals__media">
                            <?php $video($goal['file'], $goal['poster'], 'acq-goals__video', ['autoplay' => true, 'aria-label' => $goal['alt']]); ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="bi-dash-section acq-measure">
        <div class="container">
            <div class="bi-dash-section__intro">
                <div class="bi-dash-section__label-col">
                    <p class="bi-dash-section__eyebrow">How we measure</p>
                </div>
                <div class="bi-dash-section__body-col">
                    <h2 class="bi-dash-section__title">Every platform says it won. We check.</h2>
                    <div class="bi-dash-section__prose">
                        <p>Google, Meta and TikTok often count the same sale. We match spend to real calls, forms and orders, so you see what each channel actually brought. Runs on our <a href="<?php echo esc_url(home_url('/business-intelligence/')); ?>">business intelligence dashboards</a>.</p>
                        <p>The result is one set of numbers that marketing, sales and finance read the same way. When a channel looks great in its own report but brings few real customers, you see it, and the budget moves.</p>
                    </div>
                </div>
            </div>
            <img class="acq-measure__gif" src="<?php echo esc_url($media . 'measure.gif'); ?>" alt="Google Ads, Meta and TikTok each claim the same sale; matched to one real order, it counts once, credited to Meta." width="1200" height="360" loading="lazy" decoding="async">
        </div>
    </section>

    <section class="bi-dash-section bi-dash-section--white acq-start">
        <div class="container">
            <div class="bi-dash-section__intro">
                <div class="bi-dash-section__label-col">
                    <p class="bi-dash-section__eyebrow">How we start</p>
                </div>
                <div class="bi-dash-section__body-col">
                    <h2 class="bi-dash-section__title">One team, from audit to scale</h2>
                    <p class="bi-dash-section__lead">Strategy, creative, media and data work on one plan, against one number.</p>
                </div>
            </div>
            <div class="bi-dash-cards bi-dash-cards--3">
                <article class="bi-dash-card">
                    <span class="bi-dash-card__num">01</span>
                    <h3 class="bi-dash-card__title">Free audit</h3>
                    <p class="bi-dash-card__text">We review your results, tracking, campaigns and creative. You get a written fix list ranked by impact.</p>
                </article>
                <article class="bi-dash-card">
                    <span class="bi-dash-card__num">02</span>
                    <h3 class="bi-dash-card__title">Plan</h3>
                    <p class="bi-dash-card__text">Channels, creative and the one number we optimize for: qualified leads, profit or installs. You see the plan, the budget split and the targets before anything goes live.</p>
                </article>
                <article class="bi-dash-card">
                    <span class="bi-dash-card__num">03</span>
                    <h3 class="bi-dash-card__title">Launch and scale</h3>
                    <p class="bi-dash-card__text">Campaigns go live with a dashboard from day one. Budget moves to what brings revenue. Every week we report on the same numbers, with what we changed and what’s next.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="faq-section faq-section--v2 acq-faq">
        <div class="container">
            <div class="faq-section__grid">
                <div class="faq-section__sidebar">
                    <h2 class="faq-section__title">FAQs</h2>
                    <p class="faq-section__text">Got more questions? Reach out to us. We’re always here to help!</p>
                </div>
                <div class="faq-list faq-list--v2">
                    <?php foreach ($faqs as $index => $faq) : ?>
                        <div class="faq-item faq-item--v2<?php echo $index === 1 ? ' is-active' : ''; ?>">
                            <div class="faq-item__header">
                                <h3 class="faq-item__question"><?php echo esc_html($faq['q']); ?></h3>
                                <span class="faq-item__icon faq-item__icon--v2" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </span>
                            </div>
                            <div class="faq-item__body">
                                <div class="faq-item__answer">
                                    <div class="faq-item__answer-text"><?php echo esc_html($faq['a']); ?></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-form-section contact-form-section--v2 acq-form" id="contact-form">
        <div class="container">
            <div class="contact-form-section__grid">
                <div class="contact-form-section__content">
                    <h2 class="contact-form-section__title">Find out where your budget leaks.</h2>
                    <p class="contact-form-section__text">Book a free audit. A strategist reviews your accounts and comes back with what to fix first.</p>
                    <p class="contact-form-section__text acq-form__reply">We reply within 48 hours.</p>
                    <div class="contact-form-section__image">
                        <img src="<?php echo esc_url($uri . '/assets/images/form_obj.png'); ?>" alt="" width="542" height="947" loading="lazy">
                    </div>
                </div>
                <div class="contact-form-section__form">
                    <?php
                    $bottom_id = function_exists('neamob_acq_form_id') ? neamob_acq_form_id('bottom') : 0;
                    if ($bottom_id && class_exists('WPCF7')) {
                        $form_html = do_shortcode('[contact-form-7 id="' . intval($bottom_id) . '" title="ACQ Bottom"]');
                        $form_html = preg_replace('/\[recaptcha[^\]]*\]/i', '', $form_html);
                        echo $form_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();
