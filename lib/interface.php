<?php
/**
 * Functions to present the plugin user interface
 *
 * @since		1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds the plugin's UTM parameters to an outbound Sheet Monkey link so signups
 * from the plugin show up as their own channel. $placement names where the link sits.
 * @since 1.1.0
 */
function sheetmonkey_link( $url, $placement ) {
	return add_query_arg( array(
		'utm_source'   => 'wordpress',
		'utm_medium'   => 'plugin',
		'utm_campaign' => 'cf7',
		'utm_content'  => $placement,
	), $url );
}

/**
 * Displays general information on the plugin.
 * @since 1.0
 */
 function sheetmonkey_info_page( ) {
?>
	<div class='wrap'>
		<h2>
			🐵 Contact Form 7 to Google Sheets
		</h2>
		<h4>A free plugin by Sheet Monkey</h4>
		<div style='display: flex; align-items: start; gap: 15px;' class="card">
			<div>
				<h2 class="title">What is Sheet Monkey?</h2>
				<div class="inside">
					<p>
						Sheet Monkey is a service that connects your forms to Google Sheets. It handles the
						difficult work for you in a secure, scalable service, so all you need to connect
						your forms to Google Sheets is an account.
					</p>
					<p>
						Connecting your forms to Google Sheets requires a free Sheet Monkey account.
					</p>
					<p>
						<a href="<?php echo esc_url( sheetmonkey_link( 'https://dashboard.sheetmonkey.io/', 'info-page-get-started' ) ); ?>" class="button button-primary" target='_blank'>Get Started</a> &nbsp;
						<a href="<?php echo esc_url( sheetmonkey_link( 'https://sheetmonkey.io/platforms/wordpress', 'info-page-learn-more' ) ); ?>" target='_blank'>Learn More...</a>
					</p>
				</div>
			</div>
			<img src="<?php echo esc_url( plugins_url( 'monkey.png', dirname( __FILE__ ) ) ); ?>" width="150" style="float: right" />
		</div>
		<div class="card">
			<h2 class="title">Why this plugin?</h2>
				<div class="inside">
					<p>
						As we looked at the options for connecting CF7 to Google Sheets, they all 
						seemed too complicated and risky, storing sensitive Google Credentials in your WordPress database. We built this to be:
					</p>
					<ul>
						<li>✅ <strong>Simple.</strong> It shouldn't take 10 steps to send your form data to Sheets.</li>
						<li>✅ <strong>Secure.</strong> By handling the connection in Sheet Monkey's cloud and not on the WordPress host, you protect your Google credentials from hackers and malicious plugins.</li>
						<li>✅ <strong>No Adware.</strong> The plugin shouldn't be constantly bugging you to upgrade.</li>
					</ul>
				</div>	
		</div>
		<div class="card">
			<h2 class="title">Plans</h2>
			<div class="inside">
				<p>
					The <strong>free plan</strong> includes 1 form and 100 submissions a month. Submissions over the limit are held, not lost,
					and are sent to your sheet when you upgrade.
				</p>
				<p>
					<strong>Pro</strong> ($79/year) adds unlimited forms and submissions, file uploads, email notifications and autoresponders.
				</p>
				<p>
					<a href="<?php echo esc_url( sheetmonkey_link( 'https://dashboard.sheetmonkey.io/checkout', 'info-page-upgrade' ) ); ?>" target='_blank'>See plans and upgrade</a>
				</p>
			</div>
		</div>
		<div class="card">
			<h2 class="title">Video guide</h2>
			<iframe width="100%" height="315" src="https://www.youtube.com/embed/jdjexcjAhaU" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
		</div>
	</div>
<?php
}

/**
* Displays the editor panel for the form.
* 
* This editor panel should appear as a tab the Contact Form 7 interface.
* @since 1.0
*/
function sheetmonkey__editor_panel_google_sheet( $post ) {
	$form_action = sheetmonkey_get_form_action( $post->id() );
?>
	<style>
		.sm-form a {
			text-decoration: none;
		}
	</style>
	<div class="wrap sm-form">
		<h2>Connect to Google Sheets</h2>
			<fieldset style="display: flex; flex-direction: column; gap: 15px; margin-top: 15px;" class="inside">
				<div style="display: flex; align-items: center; gap: 10px;">
					<label>
						Form Action URL
					</label>
					<input 
						type="text"
						name="sheetmonkey[form-action]" 
						id="sheetmonkey-form-action" 
						style="flex: 1"
						placeholder="https://..."
						value="<?php echo esc_attr( $form_action ); ?>"
					/>
					<a href="#" class='sm-link' onClick="document.getElementById('sheetmonkey-form-action').value = ''; disableSMLinks();" style="text-decoration: none;">
						<span class="dashicons dashicons-trash"></span>
						Disable
					</a>
					<a href="#" class='sm-link' id="sheet-monkey-settings" target="_blank">
						<span class="dashicons dashicons-admin-generic"></span>
						Settings
					</a>
				</div>
				<div style="display: flex; align-items: center; gap: 10px;">
					<a href="<?php echo esc_url( sheetmonkey_link( 'https://dashboard.sheetmonkey.io/', 'editor-panel-get-url' ) ); ?>" target="_blank">
						Get my form action URL
						<span class="dashicons dashicons-external"></span>
					</a>
					<a href="<?php echo esc_url( sheetmonkey_link( 'https://sheetmonkey.io/blog/how-to-submit-wordpress-contact-form-7-to-google-sheets', 'editor-panel-help' ) ); ?>" target="_blank">
						<span class="dashicons dashicons-editor-help"></span>
						Help
					</a>
				</div>
				<p class="description">
					Free Sheet Monkey accounts include 100 submissions a month. File upload fields need a paid plan, with file uploads turned on for the form in Sheet Monkey.
					<a href="<?php echo esc_url( sheetmonkey_link( 'https://dashboard.sheetmonkey.io/checkout', 'editor-panel-upgrade' ) ); ?>" target="_blank">See plans</a>
				</p>
			</fieldset>
			<script>
			const parseSMURL = (url) => {
				const [protocol, _, host, form, formId] = url.split('/');
				if(form === 'form' && formId) {
					return formId;
				}
				return false;
			}
			const enableSMLinks = (formId) => {
				if(!formId) return disableSMLinks();
				document.getElementById('sheet-monkey-settings').href = `https://dashboard.sheetmonkey.io/edit/${encodeURIComponent(formId)}?utm_source=wordpress&utm_medium=plugin&utm_campaign=cf7&utm_content=editor-panel-settings`;
				document.querySelectorAll('.sm-link').forEach(el => el.setAttribute('style', 'visibility: visible'));
			}
			const disableSMLinks = () => {
				document.querySelectorAll('.sm-link').forEach(el => el.setAttribute('style', 'visibility: hidden'));
			}
			document.getElementById('sheetmonkey-form-action').oninput = (event) => {
				const value = event.target.value;
				const formId = parseSMURL(value);
				if(formId) {
					enableSMLinks(formId);
				} else {
					disableSMLinks();
				}
			}
			enableSMLinks(parseSMURL(<?php echo wp_json_encode( $form_action ); ?>));
		</script>
	</div>
<?php 
}
