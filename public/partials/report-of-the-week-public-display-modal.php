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

<!-- Modal -->
<div id="row-video-modal" class="z-50! inset-0! justify-center! items-center! p-4! fixed!">
	<div class="bg-white! shadow-2xl! rounded-lg! w-full! max-w-4xl! overflow-hidden!">
		<!-- Modal Header -->
		<div class="justify-between! items-center! bg-stone-900! bg-linear-to-r! px-6! py-2! flex!">
			<h2 id="row-video-title" class="font-bold! text-stone-200! text-xl!"></h2>
			<button id="row-close-modal" class="font-bold! text-2xl! text-white! hover:text-gray-200! transition!">&times;</button>
		</div>
		
		<!-- Modal Body -->
		<div class="bg-black! p-6!">
			<div class="bg-black! pt-[56.25%]! w-full! relative!">
				<iframe 
					id="row-video-iframe"
					class="top-0! left-0! w-full! h-full! absolute!"
					src="" 
					title="YouTube video player" 
					frameborder="0" 
					allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
					allowfullscreen>
				</iframe>
			</div>
		</div>
	</div>
</div>