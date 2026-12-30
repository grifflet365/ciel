<?php
/**
 * ブログの表示に使う小さな関数
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** カテゴリーを文字コード順に並べる(サーバーによって、ひらがな・カタカナの並びが変わるのを防ぐ) */
function ciel_sort_cats( $cats ) {
	usort( $cats, function ( $a, $b ) {
		return strcmp( $a->name, $b->name );
	} );
	return $cats;
}

/** 記事に付ける代表カテゴリー(既存サイトと同じ選び方: 文字コード順の先頭) */
function ciel_post_cat() {
	$c = ciel_sort_cats( get_the_category() );
	return $c ? $c[0] : null;
}

/** 一覧用の写真: アイキャッチ、なければ本文の最初の写真 */
function ciel_post_thumb() {
	if ( has_post_thumbnail() ) {
		return (string) get_the_post_thumbnail_url( null, 'medium_large' );
	}
	return preg_match( '/<img[^>]+src="([^"]+)"/i', get_post()->post_content, $m ) ? html_entity_decode( $m[1] ) : '';
}

/** 一覧用の書き出し */
function ciel_post_lead( $len = 100 ) {
	$t = has_excerpt() ? get_the_excerpt() : strip_shortcodes( excerpt_remove_blocks( get_post()->post_content ) );
	$t = html_entity_decode( wp_strip_all_tags( preg_replace( '/<(br|\/p|\/h\d|\/li)[^>]*>/i', ' ', $t ) ), ENT_QUOTES, 'UTF-8' );
	$t = trim( preg_replace( '/[\s\x{00A0}\x{3000}]+/u', ' ', $t ) );
	return mb_strlen( $t ) > $len ? mb_substr( $t, 0, $len ) . '…' : $t;
}

/* ---------- v1.6: ブログのカテゴリーを既存サイトに合わせる ---------- */
add_action( 'init', function () {
	if ( 5 !== (int) get_option( 'ciel_seed_ver', 0 ) ) {
		return;
	}
	$news = get_category_by_slug( 'news' );
	if ( $news && 'お知らせ' === $news->name ) {
		wp_update_term( $news->term_id, 'category', array( 'name' => '当院よりお知らせ' ) );
	}
	$all = get_category_by_slug( 'all' );
	$id  = $all ? $all->term_id : 0;
	if ( ! $id ) {
		$r  = wp_insert_term( 'ブログ一覧', 'category', array( 'slug' => 'all' ) );
		$id = is_wp_error( $r ) ? 0 : (int) $r['term_id'];
	}
	if ( $id ) {
		update_option( 'default_category', $id ); // カテゴリーを選び忘れた記事もブログに出す
	}
	update_option( 'ciel_seed_ver', 6 );
}, 33 );
