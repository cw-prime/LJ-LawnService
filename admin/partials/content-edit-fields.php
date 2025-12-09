<?php
// Renders edit fields for a given section. Expects $section and $payload to be defined.
$type = $section['section_type'] ?? '';

$val = function($key, $default = '') use ($payload) {
    return htmlspecialchars($payload[$key] ?? $default);
};

$list_value = function($key) use ($payload) {
    $items = $payload[$key] ?? [];
    if (!is_array($items)) {
        return htmlspecialchars((string) $items);
    }
    return htmlspecialchars(implode("\n", $items));
};
?>

<?php if ($type === 'hero'): ?>
    <div class="content-form-grid">
        <div class="mb-3">
            <label class="form-label">Headline</label>
            <input type="text" name="headline" class="form-control" value="<?php echo $val('headline'); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Subheadline</label>
            <input type="text" name="subheadline" class="form-control" value="<?php echo $val('subheadline'); ?>">
        </div>
    </div>
    <div class="content-form-grid">
        <div class="mb-3">
            <label class="form-label">Background Image URL</label>
            <input type="text" name="background_image" class="form-control" value="<?php echo $val('background_image'); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">CTA Text</label>
            <input type="text" name="cta_text" class="form-control" value="<?php echo $val('cta_text'); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">CTA URL</label>
            <input type="text" name="cta_url" class="form-control" value="<?php echo $val('cta_url'); ?>">
        </div>
    </div>
    <div class="content-form-grid">
        <div class="mb-3">
            <label class="form-label">Secondary CTA Text</label>
            <input type="text" name="secondary_cta_text" class="form-control" value="<?php echo $val('secondary_cta_text'); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Secondary CTA URL</label>
            <input type="text" name="secondary_cta_url" class="form-control" value="<?php echo $val('secondary_cta_url'); ?>">
        </div>
    </div>
<?php elseif ($type === 'rich_text'): ?>
    <div class="mb-3">
        <label class="form-label">Heading</label>
        <input type="text" name="heading" class="form-control" value="<?php echo $val('heading'); ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Body</label>
        <textarea name="body" class="form-control" rows="4"><?php echo $payload['body'] ?? ''; ?></textarea>
    </div>
<?php elseif ($type === 'list'): ?>
    <div class="mb-3">
        <label class="form-label">Heading</label>
        <input type="text" name="heading" class="form-control" value="<?php echo $val('heading'); ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Items (one per line)</label>
        <textarea name="items" class="form-control" rows="4"><?php echo $list_value('items'); ?></textarea>
    </div>
<?php elseif ($type === 'timeline_item'): ?>
    <div class="content-form-grid">
        <div class="mb-3">
            <label class="form-label">Year</label>
            <input type="text" name="year" class="form-control" value="<?php echo $val('year'); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Heading</label>
            <input type="text" name="heading" class="form-control" value="<?php echo $val('heading'); ?>">
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"><?php echo $payload['description'] ?? ''; ?></textarea>
    </div>
<?php elseif ($type === 'faq'): ?>
    <div class="mb-3">
        <label class="form-label">Question</label>
        <input type="text" name="question" class="form-control" value="<?php echo $val('question'); ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Answer</label>
        <textarea name="answer" class="form-control" rows="3"><?php echo $payload['answer'] ?? ''; ?></textarea>
    </div>
<?php elseif ($type === 'service_card'): ?>
    <div class="content-form-grid">
        <div class="mb-3">
            <label class="form-label">Service Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo $val('name'); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Tagline</label>
            <input type="text" name="tagline" class="form-control" value="<?php echo $val('tagline'); ?>">
        </div>
    </div>
    <div class="content-form-grid">
        <div class="mb-3">
            <label class="form-label">Starting Price</label>
            <input type="text" name="price" class="form-control" value="<?php echo $val('price'); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">CTA URL</label>
            <input type="text" name="cta_url" class="form-control" value="<?php echo $val('cta_url'); ?>">
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Media URL</label>
        <input type="text" name="media_url" class="form-control" value="<?php echo $val('media_url'); ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Included Items (one per line)</label>
        <textarea name="items" class="form-control" rows="4"><?php echo $list_value('items'); ?></textarea>
    </div>
<?php elseif ($type === 'team_member'): ?>
    <div class="content-form-grid">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo $val('name'); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Role</label>
            <input type="text" name="role" class="form-control" value="<?php echo $val('role'); ?>">
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Bio</label>
        <textarea name="bio" class="form-control" rows="3"><?php echo $payload['bio'] ?? ''; ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Photo URL</label>
        <input type="text" name="photo_url" class="form-control" value="<?php echo $val('photo_url'); ?>">
    </div>
<?php elseif ($type === 'contact_info'): ?>
    <div class="content-form-grid">
        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="<?php echo $val('phone'); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?php echo $val('email'); ?>">
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Address</label>
        <input type="text" name="address" class="form-control" value="<?php echo $val('address'); ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Hours (one per line)</label>
        <textarea name="hours" class="form-control" rows="3"><?php echo $list_value('hours'); ?></textarea>
    </div>
<?php elseif ($type === 'cta'): ?>
    <div class="mb-3">
        <label class="form-label">Heading</label>
        <input type="text" name="heading" class="form-control" value="<?php echo $val('heading'); ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Subheading</label>
        <input type="text" name="subheading" class="form-control" value="<?php echo $val('subheading'); ?>">
    </div>
    <div class="content-form-grid">
        <div class="mb-3">
            <label class="form-label">Primary CTA Text</label>
            <input type="text" name="primary_text" class="form-control" value="<?php echo $val('primary_text'); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Primary CTA URL</label>
            <input type="text" name="primary_url" class="form-control" value="<?php echo $val('primary_url'); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Secondary CTA Text</label>
            <input type="text" name="secondary_text" class="form-control" value="<?php echo $val('secondary_text'); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Secondary CTA URL</label>
            <input type="text" name="secondary_url" class="form-control" value="<?php echo $val('secondary_url'); ?>">
        </div>
    </div>
<?php else: ?>
    <div class="mb-3">
        <label class="form-label">Content</label>
        <textarea name="body" class="form-control" rows="3"><?php echo $payload['body'] ?? ''; ?></textarea>
    </div>
<?php endif; ?>
