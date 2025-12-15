<?php

/**
 * Provide a public-facing view for the plugin
 *
 * This file is used to markup the public-facing aspects of the plugin.
 *
 * @link       https://adples.com
 * @since      1.0.0
 *
 * @package    Report_Of_The_Week
 * @subpackage Report_Of_The_Week/public/partials
 */
?>

<div class="row-widget rotw-container">
	<div class="bg-white! mx-auto! max-w-7xl!">
		<div class="bg-stone-900! px-6! py-4! rounded-lg! row-filter">
			
			<div class="mx-auto! max-w-7xl!">
				<div class="flex-wrap! justify-between! items-center! gap-4! flex!">
					
					<div class="flex-col! flex!">
						<img src="<?php echo esc_url( plugin_dir_url( __FILE__ ) . '../images/reviewbrah.webp' ); ?>" alt="Filter Icon" class="border border-stone-700! rounded-full w-20 not-prose" />	
					</div>
					<!-- Category Select -->
					<div class="flex-col! flex!">
						<div class="flex-wrap! justify-between! items-center! gap-4! flex!">
							<div class="flex-col! flex!">
								<label class="text-sm! text-stone-200!">Category</label>
								<div class="rotw-select">
									<select id="row-category" class="bg-white! py-2! pl-3! border-gray-300! hover:border-blue-400! focus:border-transparent! rounded-lg! focus:outline-none! focus:ring-2! focus:ring-blue-500! w-full! text-gray-900! text-sm! border! transition!">
										<?php foreach ( $categories as $cat ) : ?>
											<option value="<?php echo esc_attr( $cat ); ?>" <?php selected( $cat, $default_category ); ?>>
												<?php echo esc_html( $cat ); ?>
											</option>
										<?php endforeach; ?>
									</select>
								</div>
							</div>
					

					<!-- Minimum Rating Input -->
							<div class="flex-col! flex!">
								<label class="text-sm! text-stone-200!">Min. Rating</label>
								<input type="number" id="minRating" min="0" max="10" value="<?php echo esc_attr( $default_min_rating ); ?>" placeholder="Min Rating" class="bg-white! px-3! py-2! border-gray-300! hover:border-blue-400! focus:border-transparen! rounded-lg! focus:outline-none! focus:ring-2! focus:ring-blue-500! w-28! text-gray-900! text-sm! border! transition!" />
							</div>
					

					<!-- Limit Input -->
							<div class="flex-col! flex!">
								<label class="text-sm! text-stone-200!">Limit</label>
								<input type="number" id="limit" min="1" max="20" value="<?php echo esc_attr( $limit ); ?>" placeholder="Limit" class="bg-white! px-3! py-2! border-gray-300! hover:border-blue-400! focus:border-transparen! rounded-lg! focus:outline-none! focus:ring-2! focus:ring-blue-500! w-28! text-gray-900! text-sm! border! transition!" />			
							</div>
						</div>
					</div>
										

					<!-- Filter Button -->
					<button id="row-filter-btn" class="hover:bg-stone-700! px-4! py-2! border-stone-700! rounded-4xl! text-stone-200! whitespace-nowrap! border! transition!">
						Get Reports
					</button>
				</div>
			</div>

		</div>

		<div id="row-container">
			<?php if ( ! empty( $reports ) ) : ?>
				<div class="md:flex-wrap! md:flex!">
				<?php foreach ( $reports as $report ) : ?>
					<?php include plugin_dir_path( __FILE__ ) . '/report-of-the-week-public-display-data.php'; ?>
				<?php endforeach; ?>
				</div>
			<?php else : ?>
				<p>No reports available.</p>
			<?php endif; ?>
		</div>

		<?php require plugin_dir_path( __FILE__ ) . '/report-of-the-week-public-display-modal.php'; ?>

	</div>
</div>
