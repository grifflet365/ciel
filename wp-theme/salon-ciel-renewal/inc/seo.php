<?php
/**
 * 検索・SNS・Googleマップ向けの情報(タイトル、説明文、店舗の構造化データ)。
 * SEOプラグインを入れた場合は、二重にならないよう自動で止まる。
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const CIEL_SITE_NAME = 'Salon Ciel. Chiba';

function ciel_seo_plugin_active() {
	return defined( 'AIOSEO_VERSION' ) || defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SSP_VERSION' );
}

add_filter( 'document_title_parts', function ( $parts ) {
	if ( ciel_seo_plugin_active() ) {
		return $parts;
	}
	unset( $parts['tagline'] );
	if ( is_front_page() ) {
		$parts['title'] = '蘇我駅西口 徒歩1分の整体・美容サロン';
	}
	$parts['site'] = is_front_page() ? CIEL_SITE_NAME : '蘇我駅の整体 ' . CIEL_SITE_NAME;
	return $parts;
} );

add_filter( 'document_title_separator', function () {
	return '|';
} );

function ciel_seo_description() {
	if ( is_front_page() ) {
		return 'JR蘇我駅西口徒歩1分の整体サロン。肩こり・腰痛・膝の痛みなどをVIM療法で施術します。' . ciel_opt( 'trial_label' ) . ' ' . ciel_opt( 'trial_price' ) . '円(税込)。スカルプケア・メンズ脱毛・ヘッドスパも。';
	}
	if ( is_page() ) {
		$m = ciel_page_meta( get_post_field( 'post_name', get_queried_object_id() ) );
		if ( ! empty( $m['desc'] ) ) {
			return $m['desc'];
		}
	}
	if ( is_singular() ) {
		$t = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( get_the_excerpt( get_queried_object_id() ) ) ) );
		if ( $t ) {
			return mb_substr( $t, 0, 110 );
		}
	}
	return '';
}

/** 「10:00〜21:00」のような文字から開店・閉店時刻を取り出す */
function ciel_parse_hours( $text ) {
	return preg_match( '/(\d{1,2}):(\d{2})\D+(\d{1,2}):(\d{2})/u', $text, $m )
		? array( sprintf( '%02d:%s', $m[1], $m[2] ), sprintf( '%02d:%s', $m[3], $m[4] ) )
		: array();
}

function ciel_business_schema() {
	$week   = array( '月' => 'Monday', '火' => 'Tuesday', '水' => 'Wednesday', '木' => 'Thursday', '金' => 'Friday' );
	$end    = array( '土' => 'Saturday', '日' => 'Sunday' );
	$closed = array();
	if ( preg_match_all( '/([月火水木金土日])曜/u', ciel_opt( 'closed_day' ), $c ) ) {
		$closed = $c[1];
	}
	$spec = array();
	foreach ( array( array( 'hours_weekday', $week ), array( 'hours_weekend', $end ) ) as $s ) {
		$h    = ciel_parse_hours( ciel_opt( $s[0] ) );
		$days = array_values( array_diff_key( $s[1], array_flip( $closed ) ) );
		if ( $h && $days ) {
			$spec[] = array( '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $days, 'opens' => $h[0], 'closes' => $h[1] );
		}
	}
	return array(
		'@context'                  => 'https://schema.org',
		'@type'                     => 'HealthAndBeautyBusiness',
		'name'                      => CIEL_SITE_NAME,
		'alternateName'             => 'そが西口整体Ciel',
		'url'                       => home_url( '/' ),
		'image'                     => ciel_image_url( 'hero', 'consult.jpg' ),
		'telephone'                 => ciel_opt( 'phone' ),
		'address'                   => array(
			'@type'           => 'PostalAddress',
			'postalCode'      => ciel_opt( 'zip' ),
			'addressRegion'   => '千葉県',
			'streetAddress'   => preg_replace( '/^千葉県/u', '', ciel_opt( 'address' ) ),
			'addressCountry'  => 'JP',
		),
		'openingHoursSpecification' => $spec,
	);
}

add_action( 'wp_head', function () {
	if ( ciel_seo_plugin_active() || is_404() ) {
		return;
	}
	$desc = ciel_seo_description();
	$img  = ciel_image_url( 'hero', 'consult.jpg' );
	if ( is_page() && ! is_front_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		$m    = ciel_page_meta( $slug );
		if ( ! empty( $m['img'] ) ) {
			$img = ciel_image_url( 'page_' . $slug, $m['img'] );
		}
	} elseif ( is_single() && has_post_thumbnail() ) {
		$img = get_the_post_thumbnail_url( null, 'large' );
	}
	$tags = array(
		'og:site_name' => CIEL_SITE_NAME,
		'og:locale'    => 'ja_JP',
		'og:type'      => is_single() ? 'article' : 'website',
		'og:title'     => wp_get_document_title(),
		'og:image'     => $img,
	);
	if ( is_singular() ) {
		$tags['og:url'] = get_permalink( get_queried_object_id() );
	}
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		$tags['og:description'] = $desc;
	}
	foreach ( $tags as $k => $v ) {
		echo '<meta property="' . esc_attr( $k ) . '" content="' . esc_attr( $v ) . '">' . "\n";
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	if ( is_front_page() || is_page( array( 'acmap', 'about' ) ) ) {
		echo '<script type="application/ld+json">' . wp_json_encode( ciel_business_schema(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . '</script>' . "\n";
	}
}, 5 );
