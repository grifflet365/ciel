<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main>
<?php while ( have_posts() ) :
	the_post();
	$cat  = ciel_post_cat();
	$prev = get_previous_post();
	$next = get_next_post();
	?>
  <div class="sub-hero"><div class="wrap">
    <div class="crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">HOME</a><?php if ( $cat ) : ?> / <a href="<?php echo esc_url( get_category_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a><?php endif; ?></div>
    <div class="pmeta"><time class="meta-date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time><?php if ( $cat ) : ?><a class="cat" href="<?php echo esc_url( get_category_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a><?php endif; ?></div>
    <h1 style="font-size:clamp(24px,4vw,36px);line-height:1.6"><?php the_title(); ?></h1>
  </div></div>
  <div class="top-bg"><div class="blog-cols">
    <div class="blog-main">
      <?php // 本文に写真がある記事では、同じ写真が二重に出ないようアイキャッチを省く。 ?>
      <?php if ( has_post_thumbnail() && false === strpos( get_the_content(), '<img' ) ) : ?>
      <figure class="entry-eye"><?php the_post_thumbnail( 'large' ); ?></figure>
      <?php endif; ?>
      <article class="entry"><?php the_content(); ?></article>
      <?php if ( $prev || $next ) : ?>
      <nav class="prevnext" aria-label="前後の記事">
        <?php if ( $prev ) : ?><a class="pv" href="<?php echo esc_url( get_permalink( $prev ) ); ?>"><small>‹ 前の記事</small><?php echo esc_html( get_the_title( $prev ) ); ?></a><?php endif; ?>
        <?php if ( $next ) : ?><a class="nx" href="<?php echo esc_url( get_permalink( $next ) ); ?>"><small>次の記事 ›</small><?php echo esc_html( get_the_title( $next ) ); ?></a><?php endif; ?>
      </nav>
      <?php endif; ?>
      <div class="more"><a href="<?php echo esc_url( ciel_blog_url() ); ?>">ブログ一覧へ</a></div>
    </div>
    <?php get_template_part( 'template-parts/side-menu' ); ?>
  </div></div>
  <?php get_template_part( 'template-parts/cta' ); ?>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
