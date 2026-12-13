<?php

namespace LingoWP\Admin;

use LingoWP\Language\Infrastructure\OptionLanguageRegistry;

/**
 * A one-time ask for a WordPress.org review, shown once the site has its
 * first published translated language: that is the moment Linvara has done
 * its job and the admin has something to rate.
 *
 * Kept within the WordPress.org plugin guidelines on admin notices:
 * - only administrators (manage_options) see it,
 * - only on Linvara's own screens, never on the Dashboard or other pages,
 * - every choice hides it: "Leave a review" and "Don't ask again" for good,
 *   "Maybe later" for SNOOZE_DAYS, after which it can come back once.
 *
 * The state is one site option, listed in PluginDataCleanup so an uninstall
 * removes it. Choices go through admin-post.php with a nonce, so the notice
 * needs no JavaScript.
 */
class ReviewNotice
{
    public const OPTION     = 'lingowp_review_notice';
    public const CAPABILITY = 'manage_options';
    public const ACTION     = 'lingowp_review_notice';
    public const REVIEW_URL = 'https://wordpress.org/support/plugin/linvara/reviews/#new-post';

    private const SNOOZE_DAYS = 30;

    private OptionLanguageRegistry $registry;

    public function __construct(OptionLanguageRegistry $registry)
    {
        $this->registry = $registry;
    }

    public function register(): void
    {
        add_action('admin_notices', [$this, 'maybeRender']);
        add_action('admin_post_' . self::ACTION, [$this, 'handleChoice']);
    }

    public function maybeRender(): void
    {
        if (!current_user_can(self::CAPABILITY)) {
            return;
        }

        // Nothing to review until a translated language is live on the site.
        if ($this->registry->getTargetLanguages() === []) {
            return;
        }

        $state = $this->state();
        if ($state['dismissed'] || $state['snoozed_until'] > time()) {
            return;
        }

        $screen = function_exists('get_current_screen') ? get_current_screen() : null;
        $id     = is_object($screen) ? (string) ($screen->id ?? '') : '';
        if ($id !== 'toplevel_page_lingowp' && strpos($id, 'lingowp_page_') !== 0) {
            return;
        }

        printf(
            '<div class="notice notice-info"><p>%s</p><p>%s &nbsp; %s &nbsp; %s</p></div>',
            esc_html__('Your first translated language is live. If Linvara helped, a short review on WordPress.org helps other site owners find it.', 'linvara'),
            sprintf(
                '<a class="button button-primary" href="%s" target="_blank" rel="noopener noreferrer">%s</a>',
                esc_url($this->choiceUrl('review')),
                esc_html__('Leave a review', 'linvara')
            ),
            sprintf(
                '<a class="button" href="%s">%s</a>',
                esc_url($this->choiceUrl('later')),
                esc_html__('Maybe later', 'linvara')
            ),
            sprintf(
                '<a href="%s">%s</a>',
                esc_url($this->choiceUrl('dismiss')),
                esc_html__('Don\'t ask again', 'linvara')
            )
        );
    }

    /**
     * Saves the admin's choice, then sends them on: to the review form for
     * "review", back to the screen they came from otherwise.
     */
    public function handleChoice(): void
    {
        if (
            !current_user_can(self::CAPABILITY)
            || !isset($_GET['_wpnonce'])
            || !wp_verify_nonce(sanitize_key(wp_unslash($_GET['_wpnonce'])), self::ACTION)
        ) {
            wp_die(esc_html__('Security check failed. Please try again.', 'linvara'));
        }

        $choice = isset($_GET['choice']) ? sanitize_key(wp_unslash($_GET['choice'])) : '';
        $state  = $this->state();

        if ($choice === 'later') {
            $state['snoozed_until'] = time() + self::SNOOZE_DAYS * DAY_IN_SECONDS;
        } elseif ($choice === 'review' || $choice === 'dismiss') {
            $state['dismissed'] = true;
        }

        update_option(self::OPTION, $state, false);

        if ($choice === 'review') {
            // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect -- fixed WordPress.org review URL, never user input; wp_safe_redirect() would refuse the external host.
            wp_redirect(self::REVIEW_URL);
            exit;
        }

        $back = wp_get_referer();
        wp_safe_redirect($back ? $back : admin_url('admin.php?page=lingowp'));
        exit;
    }

    private function choiceUrl(string $choice): string
    {
        return wp_nonce_url(
            add_query_arg(
                ['action' => self::ACTION, 'choice' => $choice],
                admin_url('admin-post.php')
            ),
            self::ACTION
        );
    }

    /** @return array{dismissed: bool, snoozed_until: int} */
    private function state(): array
    {
        $stored = get_option(self::OPTION, []);
        $stored = is_array($stored) ? $stored : [];

        return [
            'dismissed'     => !empty($stored['dismissed']),
            'snoozed_until' => isset($stored['snoozed_until']) ? (int) $stored['snoozed_until'] : 0,
        ];
    }
}
