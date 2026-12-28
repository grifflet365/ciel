<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$home = home_url( '/' );
$b    = ciel_booking();
?>
<footer>
  <a class="logo" href="<?php echo esc_url( $home ); ?>">Salon Ciel.</a><br>
  <div class="flinks" style="margin-top:14px">
    <?php
    foreach ( array_merge( ciel_nav_items(), ciel_footer_items() ) as $it ) {
	    echo '<a href="' . esc_url( $it[1] ) . '">' . esc_html( $it[0] ) . '</a>';
    }
    ?>
  </div>
  <?php echo esc_html( ciel_opt( 'address' ) ); ?> / TEL <?php echo esc_html( ciel_opt( 'phone' ) ); ?><br>
  <?php echo esc_html( ciel_opt( 'hours_weekday' ) ); ?> ／ <?php echo esc_html( ciel_opt( 'hours_weekend' ) ); ?> ／ 定休日 <?php echo esc_html( ciel_opt( 'closed_day' ) ); ?><br>
  <small>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Salon Ciel. Chiba</small>
</footer>

<div class="bar">
  <a class="main" href="<?php echo esc_url( $b['reserve'] ); ?>">予約する</a>
  <a href="<?php echo esc_url( ciel_tel_href() ); ?>">電話</a>
  <a href="<?php echo esc_url( $b['line'] ); ?>">LINE</a>
</div>
<?php wp_footer(); ?>
</body>
</html>
