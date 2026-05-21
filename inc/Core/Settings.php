<?php

namespace ITY\Core;

class Settings {

	public function __construct() {
		add_action('admin_init', [$this, 'register']);
	}

	public function register() {

		register_setting(
			'ity_toolkit_group',
			'ity_toolkit_options'
		);
	}

	public static function render() {

		$options = get_option('ity_toolkit_options', []);
		$features = FeatureLoader::get_features();

		?>
		<div class="wrap">
			<h1>ITY Toolkit</h1>

			<table class="form-table">

				<?php foreach ($features as $key => $feature) : ?>

					<tr>
						<th><?php echo esc_html($feature['label']); ?></th>
						
						<td>
							<label class="ity-switch">

								<input
									type="checkbox"
									data-key="<?php echo esc_attr($key); ?>"
									<?php checked($options[$key] ?? 0, 1); ?>
								/>

								<span class="slider"></span>

							</label>

							<?php if ( ! empty($feature['actions']) ) : ?>

								<div class="ity-feature-actions">

									<?php foreach ($feature['actions'] as $action) : ?>

										<button
											type="button"
											class="button ity-action-btn"
											data-action="<?php echo esc_attr($action['action']); ?>"
										>
											<?php echo esc_html($action['label']); ?>
										</button>

									<?php endforeach; ?>

								</div>

							<?php endif; ?>
						</td>
					</tr>

				<?php endforeach; ?>

			</table>
		</div>
		<?php
	}
}
