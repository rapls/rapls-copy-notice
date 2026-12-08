<?php
/**
 * Information about the optional Pro add-on.
 *
 * @package Rapls\CopyNotice
 */

namespace Rapls\CopyNotice\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Describes the separate Pro add-on on this plugin's own screen.
 *
 * Nothing here is a feature, a setting or a gate: every free feature works
 * fully without the add-on. The add-on is detected only through the
 * rapls_cn_is_pro filter, which the add-on itself turns on. Shown only to
 * administrators, only on this plugin's screen and its row on the Plugins
 * screen, never as a site-wide notice or on the dashboard. External links are
 * limited to the two buttons on the Pro features tab; every other mention
 * links to that tab.
 */
class Upsell {

	/**
	 * Whether the Pro add-on is active.
	 *
	 * @return bool
	 */
	public static function pro_active() {
		/**
		 * Set to true by the Pro add-on.
		 *
		 * @param bool $active Default false.
		 */
		return (bool) apply_filters( RAPLS_CN_PREFIX . 'is_pro', false );
	}

	/**
	 * Whether to describe the add-on at all.
	 *
	 * @return bool
	 */
	public static function visible() {
		if ( self::pro_active() || ! current_user_can( Admin::CAPABILITY ) ) {
			return false;
		}
		/**
		 * Return false to hide every mention of the Pro add-on.
		 *
		 * @param bool $show Default true.
		 */
		return (bool) apply_filters( RAPLS_CN_PREFIX . 'show_upsell', true );
	}

	/**
	 * The add-on's page on the author's site, in the admin's language, tagged
	 * as coming from the plugin's Pro features tab.
	 *
	 * @return string
	 */
	public static function url() {
		$url = 0 === strpos( (string) get_user_locale(), 'ja' )
			? 'https://raplsworks.com/rapls-copy-notice-pro-ja/'
			: 'https://raplsworks.com/rapls-copy-notice-pro-en/';
		$url = self::utm_url( $url, 'settings', 'pro-page' );

		/**
		 * Filters the link to the Pro add-on's page.
		 *
		 * @param string $url URL.
		 */
		return (string) apply_filters( RAPLS_CN_PREFIX . 'pro_url', $url );
	}

	/**
	 * Tag a raplsworks.com link so a visit from inside the plugin can be told
	 * apart in the site's analytics. Nothing is sent: the tags are part of the
	 * link the administrator chooses to follow, and name only where it sits.
	 * Only for raplsworks.com -- never WordPress.org, GitHub or anyone else.
	 *
	 * @param string $url     raplsworks.com URL (an existing query string is kept).
	 * @param string $medium  Where the link sits: settings, plugin-row, ...
	 * @param string $content Which of several links in the same place, if any.
	 * @return string Unescaped; pass it through esc_url() on output.
	 */
	public static function utm_url( $url, $medium, $content = '' ) {
		$args = array(
			'utm_source'   => 'plugin',
			'utm_medium'   => $medium,
			'utm_campaign' => 'rapls-copy-notice',
		);
		if ( '' !== $content ) {
			$args['utm_content'] = $content;
		}
		return add_query_arg( $args, $url );
	}

	/**
	 * A one-line note next to a related screen, linking to the Pro features
	 * tab. Not a control: no inputs, no disabled state, no external link.
	 *
	 * @param string $title Short title (translated by the caller).
	 * @param string $body  One sentence (translated by the caller).
	 * @return void
	 */
	public static function row( $title, $body ) {
		if ( ! self::visible() ) {
			return;
		}
		printf(
			'<div class="rapls-cn-pro-row" role="note"><div class="rapls-cn-pro-row__main"><p class="rapls-cn-pro-row__title">%1$s <span class="rapls-cn-pro-badge">PRO</span></p><p class="rapls-cn-pro-row__body">%2$s</p></div><a class="button button-secondary" href="%3$s">%4$s</a></div>',
			esc_html( $title ),
			esc_html( $body ),
			esc_url( Admin::url( 'pro' ) ),
			esc_html__( 'View Pro features', 'rapls-copy-notice' )
		);
	}

	/**
	 * The Pro features tab: a description and two links, nothing to set.
	 *
	 * @return void
	 */
	public static function render_page() {
		if ( ! self::visible() ) {
			return;
		}

		$url = self::url();
		$cta = sprintf(
			'<a class="rapls-cn-pro-cta" href="%1$s" target="_blank" rel="noopener noreferrer">%2$s<span class="screen-reader-text"> %3$s</span></a>',
			esc_url( $url ),
			esc_html__( 'See Rapls Copy Notice Pro', 'rapls-copy-notice' ),
			/* translators: Hidden accessibility text. */
			esc_html__( '(opens in a new tab)', 'rapls-copy-notice' )
		);

		echo '<div class="rapls-cn-pro-page">';

		echo '<section class="rapls-cn-pro-hero">';
		echo '<span class="rapls-cn-pro-eyebrow">' . esc_html__( 'Rapls Copy Notice Pro — optional add-on', 'rapls-copy-notice' ) . '</span>';
		echo '<h2>' . esc_html__( 'See which passages are taken, and where they end up.', 'rapls-copy-notice' ) . '</h2>';
		echo '<p>' . esc_html__( 'Everything on the other tabs is free, and stays free: copy detection, the log, email notifications, the reader message and source link, the dashboard widget and Site Health checks. There is no trial and no limit tied to Pro.', 'rapls-copy-notice' ) . '</p>';
		echo '<p>' . esc_html__( 'Pro is a separate plugin for sites that want to act on copies, not only hear about them: understand what is copied, tell the right people, and find where it was reposted.', 'rapls-copy-notice' ) . '</p>';
		echo '<p>' . $cta . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped parts above.
		echo '</section>';

		echo '<section class="rapls-cn-pro-section"><h2>' . esc_html__( 'Free covers detection. Pro covers what you do next.', 'rapls-copy-notice' ) . '</h2>';
		echo '<table class="rapls-cn-pro-steps"><thead><tr><th scope="col">' . esc_html_x( 'Free', 'the free plugin, compared with Pro', 'rapls-copy-notice' ) . '</th><th scope="col">' . esc_html__( 'Pro adds', 'rapls-copy-notice' ) . '</th></tr></thead><tbody>';
		foreach ( array(
			array( __( 'Log of every copy', 'rapls-copy-notice' ), __( 'Statistics by post and by paragraph, against the previous period', 'rapls-copy-notice' ) ),
			array( __( 'Email: hourly summary or instant', 'rapls-copy-notice' ), __( 'Slack, Chatwork, Discord and your own webhook', 'rapls-copy-notice' ) ),
			array( __( 'One address for every copy', 'rapls-copy-notice' ), __( 'Rules that send each copy to the right place, and burst alerts', 'rapls-copy-notice' ) ),
			array( __( 'Copies of the same paragraph, listed together', 'rapls-copy-notice' ), __( 'Daily web search for those paragraphs, with your own search API key', 'rapls-copy-notice' ) ),
			array( __( 'Log on screen', 'rapls-copy-notice' ), __( 'CSV export, safe to open in a spreadsheet', 'rapls-copy-notice' ) ),
			array( __( 'Works on each site of a network', 'rapls-copy-notice' ), __( 'The 5-site license covers a whole network, with an overview of every site', 'rapls-copy-notice' ) ),
		) as $row ) {
			echo '<tr><td>' . esc_html( $row[0] ) . '</td><td>' . esc_html( $row[1] ) . '</td></tr>';
		}
		echo '</tbody></table></section>';

		echo '<section class="rapls-cn-pro-section"><h2>' . esc_html__( 'What Pro adds', 'rapls-copy-notice' ) . '</h2><div class="rapls-cn-pro-grid">';
		foreach ( array(
			array( __( 'Know which paragraphs are copied', 'rapls-copy-notice' ), __( 'Copies per day for 7, 30 or 90 days drawn against the period before, the most copied posts, and the paragraphs inside each post that readers copy most.', 'rapls-copy-notice' ) ),
			array( __( 'Notify your team where it works', 'rapls-copy-notice' ), __( 'Send each notification to Slack, Chatwork, Discord or your own system. Visitor text is quoted so it cannot mention anyone or add links.', 'rapls-copy-notice' ) ),
			array( __( 'Route by post, category and length', 'rapls-copy-notice' ), __( 'Decide which copies go to which channel, including email, and drop the ones you do not need to hear about.', 'rapls-copy-notice' ) ),
			array( __( 'Hear about bursts at once', 'rapls-copy-notice' ), __( 'Get an alert as soon as one post is copied unusually often, instead of waiting for the hourly summary.', 'rapls-copy-notice' ) ),
			array( __( 'Find reposts', 'rapls-copy-notice' ), __( 'Once a day, the most copied paragraphs are searched for on the web with your own Brave Search or SerpApi key. Review the pages found and mark each one as a repost or ignore it.', 'rapls-copy-notice' ) ),
			array( __( 'Export for reports', 'rapls-copy-notice' ), __( 'Download the log for a date range or one post as CSV, with cells that cannot run as spreadsheet formulas.', 'rapls-copy-notice' ) ),
		) as $card ) {
			echo '<div class="rapls-cn-pro-card"><h3>' . esc_html( $card[0] ) . '</h3><p>' . esc_html( $card[1] ) . '</p></div>';
		}
		echo '</div></section>';

		echo '<section class="rapls-cn-pro-section"><h2>' . esc_html__( 'Recommended for', 'rapls-copy-notice' ) . '</h2><ul class="rapls-cn-pro-list">';
		foreach ( array(
			__( 'Media sites and blogs whose articles are often quoted or reposted', 'rapls-copy-notice' ),
			__( 'Teams that work in Slack, Chatwork or Discord rather than email', 'rapls-copy-notice' ),
			__( 'Editors who want to know which passages readers value most', 'rapls-copy-notice' ),
			__( 'Networks of sites managed from one place', 'rapls-copy-notice' ),
		) as $item ) {
			echo '<li>' . esc_html( $item ) . '</li>';
		}
		echo '</ul></section>';

		echo '<section class="rapls-cn-pro-footer"><h2>' . esc_html__( 'Want to act on copies, not just count them?', 'rapls-copy-notice' ) . '</h2>';
		echo '<p>' . $cta . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped parts above.
		echo '<p class="description">' . esc_html__( 'One-time purchase, no subscription. Pro is installed next to this plugin and adds its tabs to this screen; your log and settings stay as they are.', 'rapls-copy-notice' ) . '</p>';
		echo '</section>';

		echo '</div>';
	}
}
