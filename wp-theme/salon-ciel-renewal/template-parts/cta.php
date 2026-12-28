<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$b = ciel_booking();
?>
<section id="reserve" class="cta">
  <div class="wrap">
    <span class="en">Reservation</span>
    <h2><?php echo esc_html( $b['title'] ); ?></h2>
    <a class="btn" href="<?php echo esc_url( $b['reserve'] ); ?>"><?php echo esc_html( $b['button'] ); ?></a>
    <span class="btn-sub">オンライン・お電話・LINEで受け付けています</span>
    <div class="contact3">
      <a href="<?php echo esc_url( ciel_tel_href() ); ?>">電話 <?php echo esc_html( ciel_opt( 'phone' ) ); ?></a>
      <a href="<?php echo esc_url( $b['line'] ); ?>">LINEで予約・相談</a>
      <a href="<?php echo esc_url( ciel_opt( 'contact_url' ) ); ?>">メールで問い合わせ</a>
    </div>
  </div>
</section>
