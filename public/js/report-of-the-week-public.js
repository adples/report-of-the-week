jQuery(document).ready(function ($) {
  // Enhance number inputs with custom spinners
  function initNumberInputs() {
    $('input[type="number"]').each(function () {
      if ($(this).closest(".rotw-number-input").length === 0) {
        $(this).wrap('<div class="rotw-number-input"></div>');

        const $input = $(this);
        const $wrapper = $input.closest(".rotw-number-input");

        const $spinner = $(`
          <div class="rotw-number-spinner">
            <button type="button" class="rotw-spinner-btn rotw-spinner-up" aria-label="Increase">&#10094;</button>
            <button type="button" class="rotw-spinner-btn rotw-spinner-down" aria-label="Decrease">&#10094;</button>
          </div>
        `);

        $wrapper.append($spinner);

        // Up button
        $wrapper.find(".rotw-spinner-up").on("click", function (e) {
          e.preventDefault();
          const step = parseFloat($input.attr("step")) || 1;
          const max = $input.attr("max") ? parseFloat($input.attr("max")) : Infinity;
          const currentValue = parseFloat($input.val()) || 0;
          const newValue = Math.min(currentValue + step, max);
          $input.val(newValue).trigger("change");
        });

        // Down button
        $wrapper.find(".rotw-spinner-down").on("click", function (e) {
          e.preventDefault();
          const step = parseFloat($input.attr("step")) || 1;
          const min = $input.attr("min") ? parseFloat($input.attr("min")) : -Infinity;
          const currentValue = parseFloat($input.val()) || 0;
          const newValue = Math.max(currentValue - step, min);
          $input.val(newValue).trigger("change");
        });
      }
    });
  }

  initNumberInputs();

  // Modal functionality for video playback
  function initVideoModal() {
    const $modal = $("#row-video-modal");
    const $iframe = $("#row-video-iframe");
    const $title = $("#row-video-title");
    const $closeBtn = $("#row-close-modal");

    // Open modal on report item click
    $(document).on("click", ".report-item", function (e) {
      e.preventDefault();
      e.stopPropagation();

      const videoId = $(this).data("video-id");
      const productName = $(this).data("product");

      console.log("Opening modal with video:", videoId, productName);

      $title.text(productName);
      $iframe.attr("src", `https://www.youtube.com/embed/${videoId}?autoplay=1`);
      $modal.addClass("active");
    });

    // Close modal
    $closeBtn.on("click", function (e) {
      e.preventDefault();
      e.stopPropagation();
      $modal.removeClass("active");
      $iframe.attr("src", ""); // Stop video
    });

    // Close on background click
    $modal.on("click", function (e) {
      if ($(e.target).is($modal)) {
        $modal.removeClass("active");
        $iframe.attr("src", "");
      }
    });

    // Close on Escape key
    $(document).on("keydown", function (e) {
      if (e.key === "Escape" && $modal.hasClass("active")) {
        $modal.removeClass("active");
        $iframe.attr("src", "");
      }
    });
  }

  initVideoModal();

  $("#row-filter-btn").on("click", function (e) {
    e.preventDefault();

    var $container = $("#row-container");
    var minRating = $("#minRating").val();
    var limit = $("#limit").val();
    var category = $("#row-category").val();

    $container.html("<p>Loading...</p>");

    $.ajax({
      url: ReportOfTheWeek.ajax_url,
      method: "POST",
      data: {
        action: "row_fetch_reports",
        nonce: ReportOfTheWeek.nonce,
        category: category,
        limit: limit, // or dynamic if you want
        minRating: minRating,
      },
      success: function (response) {
        if (response.success) {
          $container.html(response.data);
        } else {
          $container.html("<p>No reports found.</p>");
        }
      },
      error: function () {
        $container.html("<p>Error fetching reports.</p>");
      },
    });
  });
});
