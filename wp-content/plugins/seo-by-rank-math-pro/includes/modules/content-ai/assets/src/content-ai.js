/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n'
import { addFilter } from '@wordpress/hooks'

/**
 * Internal dependencies
 */
import createChatModeSwitcher from './ChatModeSwitcher'
import '../scss/chat-mode-switcher.scss'

// FREE applies this filter on every render. Returning a new component each time would
// remount the chat and reset its state (active session, chat mode), so cache it.
const chatModeSwitchers = new WeakMap()

addFilter(
	'rank_math_content_ai_chat_view',
	'rank-math-pro',
	( ChatView ) => {
		if ( ! chatModeSwitchers.has( ChatView ) ) {
			chatModeSwitchers.set( ChatView, createChatModeSwitcher( ChatView ) )
		}

		return chatModeSwitchers.get( ChatView )
	}
)

addFilter( 'rank_math_content_ai_credits_notice', 'rank-math-pro', () => {
	return __( 'You have reached the monthly limit for this feature. Please contact your SEO service provider to get more usage.', 'rank-math-pro' )
} )

addFilter( 'rank_math_content_ai_usage_features', 'rank-math-pro', ( features ) => {
	return [
		...features,
		{ key: 'suggest_link_opportunities', label: __( 'Link Opportunities', 'rank-math-pro' ) },
		{ key: 'related_posts', label: __( 'Related Posts', 'rank-math-pro' ) },
		{ key: 'suggest_links', label: __( 'Link Suggestions', 'rank-math-pro' ) },
	]
} )
