<?php
/**
 * ブログ一覧・カテゴリー一覧・その他のアーカイブ
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

if ( is_category() ) {
	$title = single_cat_title( '', false );
} elseif ( is_home() ) {
	$title = 'ブログ';
} elseif ( is_search() ) {
	$title = '検索結果';
} else {
	$title = get_the_archive_title();
}
?>
<main>
  <div class="sub-hero"><div class="wrap">
    <div class="crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">HOME</a> / <?php echo esc_html( wp_strip_all_tags( $title ) ); ?></div>
    <h1><?php echo esc_html( wp_strip_all_tags( $title ) ); ?></h1>
  </div></div>
  <div class="top-bg"><div class="blog-cols">
    <div class="blog-main list">
      <?php if ( have_posts() ) : ?>
      <?php while ( have_posts() ) :
	      the_post();
	      $img = ciel_post_thumb();
	      $cat = ciel_post_cat();
	      ?>
      <article class="pcard<?php echo $img ? '' : ' noimg'; ?>">
        <?php if ( $img ) : ?><a class="pic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><img loading="lazy" src="<?php echo esc_url( $img ); ?>" alt=""></a><?php endif; ?>
        <div class="tx">
          <div class="pmeta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time><?php if ( $cat ) : ?><a class="cat" href="<?php echo esc_url( get_category_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a><?php endif; ?></div>
          <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          <p><?php echo esc_html( ciel_post_lead() ); ?></p>
          <a class="readmore" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>の続きを読む">続きを読む ›</a>
        </div>
      </article>
      <?php endwhile; ?>
      <div class="pager">
        <?php
        echo wp_kses_post( paginate_links( array(
	        'prev_text' => '‹',
	        'next_text' => '›',
	        'type'      => 'plain',
        ) ) );
        ?>
      </div>
      <?php else : ?>
      <p style="text-align:center;color:#6b7782">記事がまだありません。</p>
      <?php endif; ?>
    </div>
    <?php get_template_part( 'template-parts/blog-side' ); ?>
  </div></div>
  <?php get_template_part( 'template-parts/cta' ); ?>
</main>
<?php get_footer(); ?>
