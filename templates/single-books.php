<?php
get_header();
?>

<!-- Tailwind -->
<script src="https://cdn.tailwindcss.com"></script>

<div class="container mx-auto my-12 px-4">

    <?php if (have_posts()):
        while (have_posts()):
            the_post(); ?>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div class="md:col-span-1">
                    <?php if (has_post_thumbnail()): ?>
                        <?php the_post_thumbnail('large', ['class' => 'w-full h-auto rounded-lg shadow-lg']); ?>
                    <?php endif; ?>
                </div>

                <div class="md:col-span-2">

                    <h1 class="text-4xl font-bold mb-4"><?php the_title(); ?></h1>

                    <div class="border-y border-gray-200 divide-y divide-gray-200 mb-6">
                        <div class="py-3 flex justify-between">
                            <span class="text-gray-600 font-medium">Autor:</span>
                            <span class="font-semibold"><?php the_field('book_author'); ?></span>
                        </div>
                        <div class="py-3 flex justify-between">
                            <span class="text-gray-600 font-medium">Rok wydania:</span>
                            <span class="font-semibold"><?php the_field('book_year'); ?></span>
                        </div>
                        <div class="py-3 flex justify-between">
                            <span class="text-gray-600 font-medium">Gatunek:</span>
                            <span class="font-semibold">
                                <?php
                                $field = get_field_object('book_genre');
                                $value = $field['value'];
                                $label = $field['choices'][$value];
                                echo esc_html($label);
                                ?>
                            </span>
                        </div>
                    </div>

                    <div class="book-content prose prose-lg max-w-none">
                        <?php the_content(); ?>
                    </div>

                    <a href="<?php echo get_post_type_archive_link('books'); ?>"
                        class="inline-block bg-gray-800 text-white px-6 py-3 rounded-lg font-semibold hover:bg-gray-700 transition duration-300 mt-8">
                        &laquo; Wróć do listy książek
                    </a>
                </div>
            </div>

        <?php endwhile; endif; ?>

</div>

<?php
// get_footer();
?>