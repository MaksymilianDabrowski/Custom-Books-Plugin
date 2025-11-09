<?php
get_header();
?>

<!-- Tailwind -->
<script src="https://cdn.tailwindcss.com"></script>

<div class="container mx-auto my-12 px-4">

    <h1 class="text-4xl font-bold mb-8"><?php post_type_archive_title(); ?></h1>

    <?php if (have_posts()): ?>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            <?php while (have_posts()):
                the_post(); ?>

                <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col">

                    <?php if (has_post_thumbnail()): ?>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail('medium_large', [
                                'class' => 'w-full h-48 object-cover',
                            ]); ?>
                        </a>
                    <?php endif; ?>

                    <div class="p-6 flex-grow flex flex-col">

                        <h3 class="text-xl font-semibold mb-2">
                            <a href="<?php the_permalink(); ?>" class="hover:text-blue-600 transition duration-300">
                                <?php the_title(); ?>
                            </a>
                        </h3>

                        <p class="text-gray-600 mb-4">
                            <?php the_field('book_author'); ?>
                        </p>

                        <a href="<?php the_permalink(); ?>"
                            class="inline-block bg-gray-800 text-white px-5 py-2 rounded-lg font-semibold hover:bg-gray-700 transition duration-300 mt-auto text-center">
                            Zobacz szczegóły
                        </a>
                    </div>
                </div> <?php endwhile; ?>

        </div>
        <div class="mt-12">
            <?php
            //Next page etc
            the_posts_pagination(array(
                'prev_text' => '&laquo; Poprzednia',
                'next_text' => 'Następna &raquo;',
            ));
            ?>
        </div>

    <?php else: ?>
        <p class="text-gray-600 text-lg">Nie znaleziono żadnych książek.</p>
    <?php endif; ?>

</div>
<?php
// get_footer(); 
?>