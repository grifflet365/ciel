<?php
/** トップページの左・記事ページの右に出るメニュー(PCのみ表示)。並びは既存サイトに合わせている */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$labels = ciel_part_links();
$trial  = array();
$others = array();
foreach ( ciel_get_prices() as $p ) {
	if ( '1' === get_post_meta( $p->ID, 'ciel_price_featured', true ) ) {
		$trial[] = $p;
	} else {
		$others[] = $p;
	}
}
?>
<aside class="side" aria-label="施術メニュー">
  <a class="s-face" href="<?php echo esc_url( ciel_page_url( 'profile' ) ); ?>"><img loading="lazy" src="<?php echo esc_url( ciel_image_url( 'face', 'face.jpg' ) ); ?>" alt=""><span><small>元・電車運転士の整体師</small>院長プロフィール</span></a>
  <a class="s-pic" href="<?php echo esc_url( is_front_page() ? '#vim' : home_url( '/#vim' ) ); ?>"><img loading="lazy" src="<?php echo esc_url( ciel_image_url( 'page_treatment', 'room.jpg' ) ); ?>" alt=""><span>マツエセラピー(VIM)<br>認定院です</span></a>
  <div class="s-box">
    <h2><small>Menu &amp; Price</small>施術メニュー</h2>
    <h3>お悩みから選ぶ</h3>
    <ul class="s-parts">
      <?php foreach ( ciel_part_cards() as $c ) : ?>
      <li><a href="<?php echo esc_url( ciel_page_url( $c[0] ) ); ?>"><img loading="lazy" src="<?php echo esc_url( ciel_image_url( 'page_' . $c[0], $c[3] ) ); ?>" alt=""><span><?php echo esc_html( isset( $labels[ $c[0] ] ) ? $labels[ $c[0] ] : $c[1] ); ?></span></a></li>
      <?php endforeach; ?>
    </ul>
    <?php foreach ( $trial as $p ) : ?>
    <a class="s-trial" href="<?php echo esc_url( ciel_opt( 'reserve_url' ) ); ?>">
      <span class="tag">はじめての方</span>
      <span class="t"><?php echo esc_html( $p->post_title ); ?></span>
      <b><?php echo esc_html( get_post_meta( $p->ID, 'ciel_price_value', true ) ); ?></b>
      <span class="m"><?php echo esc_html( get_post_meta( $p->ID, 'ciel_price_time', true ) ); ?>(税込)</span>
    </a>
    <?php endforeach; ?>
    <h3>整体の料金<small>税込</small></h3>
    <ul class="s-prices">
      <?php foreach ( $others as $p ) : ?>
      <li><span><?php echo esc_html( $p->post_title ); ?><small><?php echo esc_html( get_post_meta( $p->ID, 'ciel_price_time', true ) ); ?></small></span><b><?php echo esc_html( get_post_meta( $p->ID, 'ciel_price_value', true ) ); ?></b></li>
      <?php endforeach; ?>
    </ul>
    <a class="s-all" href="<?php echo esc_url( ciel_page_url( 'treatment' ) ); ?>">施術メニューをくわしく見る</a>
  </div>
  <div class="s-foot">
  <a class="btn s-btn" href="<?php echo esc_url( ciel_opt( 'reserve_url' ) ); ?>">ご予約はこちら</a>
  <a class="s-link" href="<?php echo esc_url( ciel_news_category_url() ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 16V11a6 6 0 0 1 12 0v5l2 2H4zM10 21h4"/></svg>当院からのお知らせ</a>
  <a class="s-pic s-blog" href="<?php echo esc_url( ciel_blog_url() ); ?>"><img loading="lazy" src="<?php echo esc_url( ciel_image_url( 'access', 'salon1.jpg' ) ); ?>" alt=""><span><small>Blog</small>Salon Ciel. のブログ</span></a>
  </div>
</aside>
