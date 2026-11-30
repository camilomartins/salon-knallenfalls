<?php

/**
 *
 * Template Name: Veranstaltungen
 * Template Post Type: page
 *
 */

get_header(); ?>
  <?php
  if ('' !== get_post()->post_content) { ?>
    <div class="gutenberg-content">
      
      <?php if (is_search() || (!is_singular() && 'summary' === get_theme_mod('blog_content', 'full'))) {
      	the_excerpt();
      } else {
      	the_content(__('Continue reading', 'twentytwenty'));
      } ?>
    </div>
      
  <?php }

  /**
   * Veranstaltungen im Salon Knallenfalls — grouped by month
   */
  ?>

<?php
$args = [
    'post_type'      => 'event',
    'post_status'    => 'publish',
    'posts_per_page' => 100,
    'meta_key'       => 'event-date',
    'meta_value'     => date('Ymd'),
    'meta_compare'   => '>=',
    'orderby'        => 'meta_value',
    'order'          => 'ASC',
];
$loop = new WP_Query($args);

// German month names
$month_names = [
    '01' => 'Januar', '02' => 'Februar', '03' => 'März',
    '04' => 'April',  '05' => 'Mai',     '06' => 'Juni',
    '07' => 'Juli',   '08' => 'August',  '09' => 'September',
    '10' => 'Oktober','11' => 'November','12' => 'Dezember',
];
?>

<div id="veranstaltungen" class="mt-12 md:mt-24 mx-auto container max-w-screen-lg">

    <?php if ($loop->have_posts()) : ?>

    <style>
        .program-ticket-btn, .program-ticket-sold {
            position: relative;
            padding-left: 24px;
            padding-right: 24px;
            white-space: nowrap;
        }
        .program-ticket-btn {
            background: white;
            color: black;
            transition: all 0.2s ease;
        }
        .program-ticket-btn:hover {
            background: transparent !important;
            border: 2px solid white !important;
            color: white !important;
        }
        .program-ticket-sold {
            background: #dc2626;
            color: white;
        }
        /* Titles: show completely on mobile, clamp to two lines from tablet upwards */
        @media (min-width: 782px) {
            .event-title-clamp {
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
        }
        .event-title-clamp {
            overflow-wrap: break-word;
            hyphens: auto;
        }
    </style>

    <?php
    $current_month_key = '';
    while ($loop->have_posts()) : $loop->the_post();
        $raw_date = get_post_meta(get_the_ID(), 'event-date', true);
        $event_year = '';
        $event_month = '';
        $formatted_date = '';
        if ($raw_date) {
            $event_year = substr($raw_date, 0, 4);
            $event_month = substr($raw_date, 4, 2);
            $day = substr($raw_date, 6, 2);
            $formatted_date = $day . '.' . $event_month . '.' . $event_year;
        }
        $venue = get_field('event-location');
        $venue_name = ($venue && isset($venue->post_title)) ? $venue->post_title : '';
        $is_sold_out = get_field('event-sold-out');
        $event_time = get_field('event-time');
        $date_line = $formatted_date . ($event_time ? ' · ' . $event_time . ' Uhr' : '');

        // Month heading whenever a new month starts
        $month_key = $event_year . $event_month;
        if ($month_key && $month_key !== $current_month_key) :
            $heading_margin = $current_month_key === '' ? 'mt-0' : 'mt-12 md:mt-16';
            $current_month_key = $month_key;
    ?>
        <h2 class="font-serif font-extrabold text-primary text-2xl md:text-4xl <?php echo $heading_margin; ?> mb-4 md:mb-6">
            <?php echo esc_html(($month_names[$event_month] ?? '') . ' ' . $event_year); ?>
        </h2>
    <?php endif; ?>

        <div class="event-card border-t border-gray-700 py-5 overflow-hidden">
            <a class="block md:flex md:items-center md:gap-6 hover:opacity-80 transition-opacity" href="<?php echo esc_url(get_permalink()); ?>">

                <!-- Top row: Image + Title -->
                <div class="flex items-start gap-4 md:gap-6 md:flex-1 md:items-center min-w-0">
                    <!-- Image -->
                    <div class="w-20 h-20 md:w-40 md:h-40 flex-shrink-0 bg-slate-300 overflow-hidden">
                        <?php
                        $image = get_field('event-image');
                        if ($image) {
                            echo wp_get_attachment_image($image, 'thumbnail', false, ['class' => 'w-full h-full object-cover']);
                        }
                        ?>
                    </div>

                    <!-- Artist + Info -->
                    <div class="flex-1 min-w-0">
                        <h2 class="font-serif font-extrabold text-primary text-xl md:text-2xl leading-tight event-title-clamp">
                            <?php the_title(); ?>
                        </h2>
                        <p class="md:hidden text-base text-primary font-medium mt-2">
                            <?php echo esc_html($date_line); ?>
                        </p>
                        <?php if ($venue_name) : ?>
                            <p class="md:hidden text-sm text-gray-300 mt-0.5"><?php echo esc_html($venue_name); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Ticket on mobile (full width below image + title) -->
                <div class="md:hidden mt-3">
                    <?php if ($is_sold_out) : ?>
                        <span class="program-ticket-sold block py-2 text-sm font-serif font-bold text-center cursor-not-allowed">Ausverkauft</span>
                    <?php else : ?>
                        <span class="program-ticket-btn block py-2 text-sm font-serif font-bold text-center"><span class="dashicons dashicons-tickets-alt"></span> Tickets</span>
                    <?php endif; ?>
                </div>

                <!-- Ticket + Date (desktop, stacked on md, row on lg) -->
                <div class="hidden md:flex flex-col lg:flex-row items-end lg:items-center flex-shrink-0 gap-2 lg:gap-6">
                    <div class="text-right md:order-2 lg:order-1">
                        <p class="text-primary text-lg font-medium">
                            <?php echo esc_html($date_line); ?>
                        </p>
                        <?php if ($venue_name) : ?>
                            <p class="text-base text-gray-300 font-normal mt-0.5"><?php echo esc_html($venue_name); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="md:order-1 lg:order-2">
                        <?php if ($is_sold_out) : ?>
                            <span class="program-ticket-sold py-2 inline-block text-sm font-serif font-bold text-center cursor-not-allowed">Ausverkauft</span>
                        <?php else : ?>
                            <span class="program-ticket-btn py-2 inline-block text-sm font-serif font-bold text-center"><span class="dashicons dashicons-tickets-alt"></span> Tickets</span>
                        <?php endif; ?>
                    </div>
                </div>

            </a>
        </div>
    <?php
    endwhile;
    wp_reset_postdata();
    ?>

    <!-- Last border -->
    <div class="border-t border-gray-700"></div>

    <?php else : ?>
        <p class="text-gray-400">Keine Veranstaltungen vorhanden.</p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
