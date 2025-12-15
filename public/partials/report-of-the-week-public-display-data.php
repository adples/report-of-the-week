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

<div id="<?php echo esc_attr( $report['id'] ); ?>" class="flex-col! hover:opacity-80! px-4! cursor-pointer! report-item flex! basis-1/2! transition!" data-video-id="<?php echo esc_attr( $report['videoCode'] ); ?>" data-product="<?php echo esc_attr( $report['product'] ); ?>">
	<div class="gap-4! flex!">
		<div class="shrink-0!">
			<img src="<?php echo 'https://img.youtube.com/vi/' . esc_html( $report['videoCode'] ) . '/default.jpg'; ?>" class="w-32! h-24! object-cover! rounded!"/>
		</div>
		<div class="flex-1! flex-col! justify-center! flex!">
			<ul class="space-y-2! not-prose">
				<li><strong><?php echo esc_html( $report['product'] ); ?></strong></li>
				<li class="text-gray-600! text-sm!"><?php echo esc_html( $report['manufacturer'] ); ?></li>
				<li class="pr-4!">
					<div class="items-center! gap-2! flex!">
						<div class="flex-1! bg-gray-200! rounded-full! h-2! overflow-hidden!">
							<div class="bg-green-600 rounded-full! h-full! transition-all!" style="width: <?php echo esc_attr( ( floatval( $report['rating'] ) / 10 ) * 100 ); ?>%"></div>
						</div>
						<span class="w-12! font-medium! text-gray-700! text-right! text-sm!"><?php echo esc_html( $report['rating'] ); ?>/10</span>
					</div>
				</li>
			</ul>
		</div>
	</div>
</div>
