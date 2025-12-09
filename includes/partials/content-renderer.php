<?php
/**
 * Content Renderer
 *
 * Renders flexible page sections created via the admin content manager.
 */

if (!defined('LJ_LAWN_SERVICE')) {
    exit('Direct access is not allowed.');
}

require_once __DIR__ . '/../content.php';

/**
 * Render all sections for a page.
 *
 * @param array $sections
 * @param string $page
 */
function render_page_sections(array $sections, $page = '') {
    if (empty($sections)) {
        return;
    }

    $hero_rendered = false;
    $timeline_items = [];
    $faq_items = [];
    $service_cards = [];
    $team_members = [];
    $contact_info = null;
    $cta_sections = [];

    foreach ($sections as $section) {
        $payload = decode_section_payload($section['payload'] ?? '');
        $type = $section['section_type'] ?? '';

        // Render the first hero immediately, skip additional heroes
        if ($type === 'hero') {
            if (!$hero_rendered) {
                render_hero_section($payload);
                $hero_rendered = true;
            }
            continue;
        }

        switch ($type) {
            case 'timeline_item':
                $timeline_items[] = $payload;
                break;
            case 'faq':
                $faq_items[] = $payload;
                break;
            case 'service_card':
                $service_cards[] = $payload;
                break;
            case 'team_member':
                $team_members[] = $payload;
                break;
            case 'contact_info':
                $contact_info = $payload;
                break;
            case 'cta':
                $cta_sections[] = $payload;
                break;
            case 'rich_text':
                render_rich_text_section($payload);
                break;
            case 'list':
                render_list_section($payload);
                break;
            default:
                // Unknown types are ignored for now
                break;
        }
    }

    if (!empty($service_cards)) {
        render_service_cards_section($service_cards);
    }

    if (!empty($timeline_items)) {
        render_timeline_section($timeline_items);
    }

    if (!empty($team_members)) {
        render_team_section($team_members);
    }

    if (!empty($faq_items)) {
        render_faq_section($faq_items);
    }

    if ($contact_info) {
        render_contact_info_section($contact_info);
    }

    if (!empty($cta_sections)) {
        foreach ($cta_sections as $cta) {
            render_cta_section($cta);
        }
    }
}

function render_hero_section($payload) {
    $headline = htmlspecialchars($payload['headline'] ?? 'Welcome');
    $subheadline = htmlspecialchars($payload['subheadline'] ?? '');
    $bg = htmlspecialchars($payload['background_image'] ?? '');
    $cta_text = htmlspecialchars($payload['cta_text'] ?? '');
    $cta_url = htmlspecialchars($payload['cta_url'] ?? '#');
    $secondary_text = htmlspecialchars($payload['secondary_cta_text'] ?? '');
    $secondary_url = htmlspecialchars($payload['secondary_cta_url'] ?? '#');
    ?>
    <section class="page-hero"<?php if ($bg): ?> style="background-image: url('<?php echo $bg; ?>');"<?php endif; ?>>
        <div class="container">
            <div class="page-hero-content">
                <h1><?php echo $headline; ?></h1>
                <?php if ($subheadline): ?>
                    <p class="page-hero-subtitle"><?php echo $subheadline; ?></p>
                <?php endif; ?>
                <div class="about-cta-buttons">
                    <?php if ($cta_text): ?>
                        <a href="<?php echo $cta_url; ?>" class="btn btn-primary btn-large"><?php echo $cta_text; ?></a>
                    <?php endif; ?>
                    <?php if ($secondary_text): ?>
                        <a href="<?php echo $secondary_url; ?>" class="btn btn-secondary btn-large"><?php echo $secondary_text; ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <?php
}

function render_rich_text_section($payload) {
    $heading = htmlspecialchars($payload['heading'] ?? '');
    $body = $payload['body'] ?? '';
    ?>
    <section class="rich-text-section">
        <div class="container">
            <?php if ($heading): ?><h2 class="section-title"><?php echo $heading; ?></h2><?php endif; ?>
            <?php if ($body): ?><div class="rich-text-body"><?php echo nl2br(htmlspecialchars($body)); ?></div><?php endif; ?>
        </div>
    </section>
    <?php
}

function render_list_section($payload) {
    $heading = htmlspecialchars($payload['heading'] ?? '');
    $items = $payload['items'] ?? [];
    ?>
    <section class="list-section">
        <div class="container">
            <?php if ($heading): ?><h2 class="section-title"><?php echo $heading; ?></h2><?php endif; ?>
            <?php if (!empty($items)): ?>
                <ul class="content-list">
                    <?php foreach ($items as $item): ?>
                        <li><?php echo htmlspecialchars($item); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </section>
    <?php
}

function render_timeline_section($items) {
    ?>
    <section class="timeline">
        <div class="container">
            <h2 class="section-title">Our Journey</h2>
            <div class="timeline-container">
                <div class="timeline-line"></div>
                <?php foreach ($items as $item): ?>
                    <div class="timeline-event">
                        <div class="timeline-year"><?php echo htmlspecialchars($item['year'] ?? ''); ?></div>
                        <div class="timeline-content">
                            <h3 class="timeline-title"><?php echo htmlspecialchars($item['heading'] ?? ''); ?></h3>
                            <p class="timeline-description"><?php echo nl2br(htmlspecialchars($item['description'] ?? '')); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
}

function render_faq_section($items) {
    ?>
    <section class="faq-section">
        <div class="container">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <div class="faq-list">
                <?php foreach ($items as $item): ?>
                    <div class="faq-item">
                        <div class="faq-question">
                            <span class="faq-text"><?php echo htmlspecialchars($item['question'] ?? ''); ?></span>
                            <span class="faq-toggle-icon">▼</span>
                        </div>
                        <div class="faq-answer">
                            <p><?php echo nl2br(htmlspecialchars($item['answer'] ?? '')); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
}

function render_service_cards_section($cards) {
    ?>
    <section class="services-grid-section">
        <div class="container">
            <h2 class="section-title">Our Services</h2>
            <div class="reasons-grid">
                <?php foreach ($cards as $card): ?>
                    <div class="reason-item">
                        <div class="reason-content">
                            <h3><?php echo htmlspecialchars($card['name'] ?? 'Service'); ?></h3>
                            <?php if (!empty($card['tagline'])): ?>
                                <p class="reason-description"><?php echo htmlspecialchars($card['tagline']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($card['price'])): ?>
                                <p class="service-price-large"><?php echo htmlspecialchars($card['price']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($card['items'])): ?>
                                <ul class="included-list">
                                    <?php foreach ($card['items'] as $item): ?>
                                        <li class="included-item"><span class="checkmark-icon">✓</span><span><?php echo htmlspecialchars($item); ?></span></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                            <?php if (!empty($card['cta_url'])): ?>
                                <a href="<?php echo htmlspecialchars($card['cta_url']); ?>" class="service-cta-link">Learn More →</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
}

function render_team_section($members) {
    ?>
    <section class="team-section">
        <div class="container">
            <h2 class="section-title">Meet the Team</h2>
            <div class="team-grid">
                <?php foreach ($members as $member): ?>
                    <div class="team-member">
                        <?php if (!empty($member['photo_url'])): ?>
                            <img src="<?php echo htmlspecialchars($member['photo_url']); ?>" alt="<?php echo htmlspecialchars($member['name'] ?? 'Team member'); ?>" class="team-photo" loading="lazy">
                        <?php endif; ?>
                        <h3 class="team-name"><?php echo htmlspecialchars($member['name'] ?? ''); ?></h3>
                        <p class="team-role"><?php echo htmlspecialchars($member['role'] ?? ''); ?></p>
                        <p class="team-bio"><?php echo htmlspecialchars($member['bio'] ?? ''); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
}

function render_contact_info_section($payload) {
    $hours = $payload['hours'] ?? [];
    ?>
    <section class="contact-info-block">
        <div class="container">
            <h2 class="section-title">Contact Info</h2>
            <div class="footer-contact-info">
                <?php if (!empty($payload['phone'])): ?>
                    <div class="footer-contact-item">
                        <div class="footer-contact-icon">📞</div>
                        <div class="footer-contact-text">
                            <a href="tel:+1<?php echo preg_replace('/[^0-9]/', '', $payload['phone']); ?>" class="footer-phone">
                                <?php echo htmlspecialchars($payload['phone']); ?>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if (!empty($payload['email'])): ?>
                    <div class="footer-contact-item">
                        <div class="footer-contact-icon">✉️</div>
                        <div class="footer-contact-text">
                            <a href="mailto:<?php echo htmlspecialchars($payload['email']); ?>" class="footer-email">
                                <?php echo htmlspecialchars($payload['email']); ?>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if (!empty($payload['address'])): ?>
                    <div class="footer-contact-item">
                        <div class="footer-contact-icon">📍</div>
                        <div class="footer-contact-text">
                            <div class="footer-address"><?php echo htmlspecialchars($payload['address']); ?></div>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if (!empty($hours)): ?>
                    <div class="footer-contact-item">
                        <div class="footer-contact-icon">🕐</div>
                        <div class="footer-contact-text">
                            <div class="footer-hours">
                                <?php foreach ($hours as $line): ?>
                                    <?php echo htmlspecialchars($line); ?><br>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php
}

function render_cta_section($payload) {
    ?>
    <section class="about-cta">
        <div class="container">
            <h2><?php echo htmlspecialchars($payload['heading'] ?? 'Ready to get started?'); ?></h2>
            <?php if (!empty($payload['subheading'])): ?>
                <p class="about-cta-subtitle"><?php echo htmlspecialchars($payload['subheading']); ?></p>
            <?php endif; ?>
            <div class="about-cta-buttons">
                <?php if (!empty($payload['primary_text'])): ?>
                    <a href="<?php echo htmlspecialchars($payload['primary_url'] ?? '#'); ?>" class="btn btn-primary btn-large">
                        <?php echo htmlspecialchars($payload['primary_text']); ?>
                    </a>
                <?php endif; ?>
                <?php if (!empty($payload['secondary_text'])): ?>
                    <a href="<?php echo htmlspecialchars($payload['secondary_url'] ?? '#'); ?>" class="btn btn-secondary btn-large">
                        <?php echo htmlspecialchars($payload['secondary_text']); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php
}
