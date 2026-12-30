<?php
/** ブログ一覧の横: 最新の投稿とカテゴリー */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$recent = get_posts( array( 'numberposts' => 5 ) );
?>
<aside class="bside" aria-label="ブログのメニュー">
  <div class="bbox">
    <h2>最新の投稿</h2>
    <ul>
      <?php foreach ( $recent as $r ) : ?>
      <li><a href="<?php echo esc_url( get_permalink( $r ) ); ?>"><time><?php echo esc_html( get_the_date( 'Y.m.d', $r ) ); ?></time><?php echo esc_html( get_the_title( $r ) ); ?></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
  <div class="bbox cats">
    <h2>カテゴリー</h2>
    <ul>
      <?php foreach ( ciel_sort_cats( get_categories() ) as $c ) : ?>
      <li<?php echo is_category( $c->term_id ) ? ' class="now"' : ''; ?>><a href="<?php echo esc_url( get_category_link( $c ) ); ?>"><?php echo esc_html( $c->name ); ?><small><?php echo (int) $c->count; ?></small></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</aside>
