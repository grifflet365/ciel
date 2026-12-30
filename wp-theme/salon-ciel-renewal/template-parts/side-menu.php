<?php
/** トップページの左メニュー(PCのみ表示)。並びは既存サイトの左メニューに合わせている */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<aside class="side" aria-label="施術メニュー">
  <a class="s-link" href="<?php echo esc_url( ciel_page_url( 'profile' ) ); ?>">院長プロフィール</a>
  <a class="s-pic" href="#vim"><img loading="lazy" src="<?php echo esc_url( ciel_image_url( 'page_treatment', 'room.jpg' ) ); ?>" alt=""><span>マツエセラピー(VIM)<br>認定院です</span></a>
  <div class="s-box">
    <h2>施術メニュー</h2>
    <h3>整体</h3>
    <ul class="s-parts">
      <?php foreach ( ciel_part_links() as $s => $t ) : ?>
      <li><a href="<?php echo esc_url( ciel_page_url( $s ) ); ?>"><?php echo esc_html( $t ); ?></a></li>
      <?php endforeach; ?>
    </ul>
    <ul class="s-prices">
      <?php foreach ( ciel_get_prices() as $p ) : ?>
      <li<?php echo '1' === get_post_meta( $p->ID, 'ciel_price_featured', true ) ? ' class="first"' : ''; ?>><span><?php echo esc_html( $p->post_title ); ?><small><?php echo esc_html( get_post_meta( $p->ID, 'ciel_price_time', true ) ); ?></small></span><b><?php echo esc_html( get_post_meta( $p->ID, 'ciel_price_value', true ) ); ?></b></li>
      <?php endforeach; ?>
    </ul>
    <a class="s-all" href="<?php echo esc_url( ciel_page_url( 'treatment' ) ); ?>">施術メニュー一覧</a>
  </div>
  <div class="s-foot">
  <a class="btn s-btn" href="<?php echo esc_url( ciel_opt( 'reserve_url' ) ); ?>">ご予約はこちら</a>
  <a class="s-link" href="<?php echo esc_url( ciel_news_category_url() ); ?>">当院からのお知らせ</a>
  <a class="s-link" href="<?php echo esc_url( ciel_blog_url() ); ?>">ブログ</a>
  </div>
</aside>
