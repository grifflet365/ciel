<?php
/**
 * 各ページの「冒頭の写真・お悩みリスト・お試し料金・検索用の説明文」。
 * 料金は、外観 → カスタマイズ → サロン情報 → お試し料金 から変えられる(空欄にすると枠ごと消える)。
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** お試し料金の初期値 */
function ciel_offer_defaults() {
	return array(
		'offer_growth'       => '6,600',
		'offer_epilation'    => '1,000',
		'offer_small-face'   => '8,500',
		'offer_herb-peeling' => '8,250',
	);
}

/** 空欄(=表示しない)を区別するため、ciel_opt ではなくこちらで読む */
function ciel_offer_price( $slug ) {
	$d = ciel_offer_defaults();
	$k = 'offer_' . $slug;
	return isset( $d[ $k ] ) ? trim( (string) get_theme_mod( 'ciel_' . $k, $d[ $k ] ) ) : '';
}

function ciel_beauty_slugs() {
	return array( 'beauty', 'small-face', 'herb-peeling', 'yomogi' );
}

/** 予約の行き先。Beauty は担当者も窓口も別なので切り替える */
function ciel_booking() {
	if ( is_page( ciel_beauty_slugs() ) ) {
		return array(
			'reserve' => ciel_opt( 'beauty_reserve_url' ),
			'line'    => ciel_opt( 'beauty_line_url' ),
			'title'   => 'ご予約・ご相談はこちらから。',
			'button'  => 'ホットペッパービューティーで予約',
		);
	}
	return array(
		'reserve' => ciel_opt( 'reserve_url' ),
		'line'    => ciel_opt( 'line_url' ),
		'title'   => 'まずは、初回お試しから。',
		'button'  => is_page( array( 'growth', 'epilation' ) ) ? 'お試し体験を予約する' : '初回お試しを予約する',
	);
}

/** ページごとの情報 */
function ciel_page_meta( $slug ) {
	$seitai = array(
		'en'    => 'Seitai',
		'offer' => array( '新規お試し整体', ciel_opt( 'trial_price' ), ciel_opt( 'trial_label' ) . '。' . ciel_opt( 'trial_note' ) ),
		'intro' => '痛む所だけでなく体全体を見て、VIM療法を軸に調整します。',
	);
	$m = array(
		'neck-shoulder' => $seitai + array(
			'img'     => 'part-neck.jpg',
			'alt'     => '首まわりの施術の様子',
			'worries' => array( '首や肩が慢性的に痛く、湿布が手放せない', 'マッサージを受けても、その場しのぎになってしまう', 'ジンジンする痛みやしびれがある' ),
			'desc'    => '長年の肩こり・首の痛みに。JR蘇我駅西口徒歩1分の整体サロン Salon Ciel. Chiba が、VIM療法で体全体を見ながら施術します。',
		),
		'waist-back'    => $seitai + array(
			'img'     => 'part-waist.jpg',
			'alt'     => '腰・背中の施術の様子',
			'worries' => array( '立っているだけで腰や背中が痛くなる', '椅子から立ち上がるとき、ギクッと痛む', '体を反らす・前に曲げると背中が痛い' ),
			'desc'    => '腰痛・背中の痛み・ぎっくり腰を繰り返す方へ。JR蘇我駅西口徒歩1分の整体サロン Salon Ciel. Chiba の施術のご案内です。',
		),
		'knees-foot'    => $seitai + array(
			'img'     => 'part-knees.jpg',
			'alt'     => '膝の施術の様子',
			'worries' => array( '階段の上り下り、特に下りがつらい', '自転車をこぐなど、曲げるときにズキズキする', 'スポーツで捻挫をして、なかなか良くならない' ),
			'desc'    => '膝の痛み・足の捻挫でお悩みの方へ。JR蘇我駅西口徒歩1分の整体サロン Salon Ciel. Chiba の施術のご案内です。',
		),
		'hip'           => $seitai + array(
			'img'     => 'part-hip.jpg',
			'alt'     => '股関節の施術の様子',
			'worries' => array( '階段の上り下りや、足を曲げると痛い', '歩き始めるとすぐ痛くなる', 'しばらく他の施術を受けたが、変わらなかった' ),
			'desc'    => '股関節の痛み・不調でお悩みの方へ。JR蘇我駅西口徒歩1分の整体サロン Salon Ciel. Chiba の施術のご案内です。',
		),
		'elbow-wrist'   => $seitai + array(
			'img'     => 'part-elbow.jpg',
			'alt'     => '手首の施術の様子',
			'worries' => array( '物を持ち上げるとき、手首がズキズキする', '肘がしびれて曲がりにくい', '手首を動かすと肘のあたりに痛みが走る' ),
			'desc'    => '肘・手首の痛みやしびれでお悩みの方へ。JR蘇我駅西口徒歩1分の整体サロン Salon Ciel. Chiba の施術のご案内です。',
		),
		'growth'        => array(
			'en'    => 'Super Scalp',
			'img'   => 'feature1.jpg',
			'alt'   => 'カウンセリングの様子',
			'intro' => 'スーパースカルプ発毛センター 千葉そが店。頭皮診断と毛髪の太さの計測は無料です。',
			'offer' => array( 'お試し発毛体験コース', ciel_offer_price( 'growth' ), '初回限定' ),
			'desc'  => '薄毛・抜け毛のご相談はスーパースカルプ発毛センター千葉そが店へ。発毛技能士・毛髪診断士が対応。JR蘇我駅西口徒歩1分。',
		),
		'epilation'     => array(
			'en'    => "Men's Epilation",
			'img'   => 'epilation.jpg',
			'alt'   => '脱毛の説明の様子',
			'intro' => '蓄熱式(SHR方式)の光脱毛。ヒゲ・脇・脚など、気になる部位をご相談ください。',
			'offer' => array( '初回お試し脱毛', ciel_offer_price( 'epilation' ), '初回限定・ホームページからのご予約限定。顔、腕、脚などから1箇所を選べます' ),
			'desc'  => '千葉市・蘇我のメンズ脱毛。蓄熱式(SHR方式)の光脱毛で、ヒゲ・脇・脚に対応。JR蘇我駅西口徒歩1分の Salon Ciel. Chiba。',
		),
		'beauty'        => array(
			'desc' => '脳洗浄®(ヘッドスパ)・ハーブピーリング・よもぎ蒸しの Beauty Salon Ciel Chiba。JR蘇我駅西口徒歩1分。',
		),
		'small-face'    => array(
			'en'    => 'Head Spa',
			'img'   => 'headspa.jpg',
			'alt'   => 'ヘッドスパの様子',
			'intro' => '足先から頭部まで、オールハンドで緊張をほどいていきます。',
			'offer' => array( '脳洗浄® 60分', ciel_offer_price( 'small-face' ), '初回限定' ),
			'desc'  => '脳洗浄®(ヘッドスパ)のご案内。オールハンドで頭・顔・デコルテまわりをほぐします。JR蘇我駅西口徒歩1分の Beauty Salon Ciel Chiba。',
		),
		'herb-peeling'  => array(
			'en'    => 'Herb Peeling',
			'img'   => 'herb.jpg',
			'alt'   => 'ハーブピーリングの施術の様子',
			'intro' => '肌の状態に合わせてパウダーを選ぶ、皮のむけないタイプのピーリングです。',
			'offer' => array( 'ベーシック(全顔)', ciel_offer_price( 'herb-peeling' ), '初回限定' ),
			'desc'  => 'ルヴィのハーブピーリング(陶肌トリートメント)のご案内。JR蘇我駅西口徒歩1分の Beauty Salon Ciel Chiba。',
		),
		'yomogi'        => array(
			'en'    => 'Yomogi Steam',
			'img'   => 'yomogi.jpg',
			'alt'   => 'よもぎ蒸しに使う生薬',
			'intro' => '顔を出したまま、専用の椅子に座って蒸気で温まります。',
			'desc'  => 'よもぎ蒸しのご案内。生薬の蒸気で体を温めます。JR蘇我駅西口徒歩1分の Beauty Salon Ciel Chiba。',
		),
		'treatment'     => array(
			'desc' => '整体メニューと料金のご案内。' . ciel_opt( 'trial_label' ) . ' ' . ciel_opt( 'trial_price' ) . '円(税込)。JR蘇我駅西口徒歩1分の Salon Ciel. Chiba。',
		),
		'feature'       => array( 'desc' => '整体・スカルプ・メンズ脱毛・Beauty をひとつの場所で。健康×美のトータルサロン Salon Ciel. Chiba の特徴をご紹介します。' ),
		'profile'       => array( 'desc' => '元電車運転士の院長・藤田利政のプロフィール。自身の腰痛の経験から整体の道へ進み、2021年に蘇我で開業しました。' ),
		'acmap'         => array( 'desc' => 'Salon Ciel. Chiba へのアクセス。' . ciel_opt( 'address' ) . '。' . ciel_opt( 'access' ) . '。' ),
	);
	return isset( $m[ $slug ] ) ? $m[ $slug ] : array();
}

/** ページ冒頭: 写真 + ひとこと + お試し料金 + 予約ボタン */
function ciel_render_page_intro( $slug ) {
	$m = ciel_page_meta( $slug );
	if ( empty( $m['img'] ) ) {
		return;
	}
	$b     = ciel_booking();
	$offer = isset( $m['offer'] ) && '' !== $m['offer'][1] ? $m['offer'] : array();
	?>
  <section class="intro alt">
    <div class="wrap">
      <div class="split">
        <figure class="photo r43"><img src="<?php echo esc_url( ciel_image_url( 'page_' . $slug, $m['img'] ) ); ?>" alt="<?php echo esc_attr( $m['alt'] ); ?>"></figure>
        <div>
          <span class="en"><?php echo esc_html( $m['en'] ); ?></span>
          <?php if ( ! empty( $m['worries'] ) ) : ?>
          <h2>こんなお悩みはありませんか</h2>
          <ul class="checks">
            <?php foreach ( $m['worries'] as $w ) : ?><li><?php echo esc_html( $w ); ?></li><?php endforeach; ?>
          </ul>
          <?php endif; ?>
          <p class="introtext"><?php echo esc_html( $m['intro'] ); ?></p>
          <?php if ( $offer ) : ?>
          <div class="offer">
            <span class="t"><?php echo esc_html( $offer[0] ); ?></span>
            <b><?php echo esc_html( $offer[1] ); ?><small>円(税込)</small></b>
            <span class="n"><?php echo esc_html( $offer[2] ); ?></span>
          </div>
          <?php endif; ?>
          <a class="btn" href="<?php echo esc_url( $b['reserve'] ); ?>"><?php echo $offer ? 'この内容で予約する' : '予約する'; ?></a>
          <?php if ( $offer && 'epilation' !== $slug && ! in_array( $slug, ciel_beauty_slugs(), true ) ) : // 脱毛1,000円は予約サイトのクーポンに無い ?><p class="hint">予約ページで「クーポン」を選び、「絞り込む」を押すと表示されます。</p><?php endif; ?>
        </div>
      </div>
    </div>
  </section>
	<?php
}

/** 写真つきカードの一覧。$items = array( slug, 見出し, 説明, 画像 ) */
function ciel_render_cards( $items, $class ) {
	echo '<div class="cards ' . esc_attr( $class ) . '">';
	foreach ( $items as $i ) {
		echo '<a href="' . esc_url( ciel_page_url( $i[0] ) ) . '"><span class="pic"><img loading="lazy" src="' . esc_url( ciel_image_url( 'page_' . $i[0], $i[3] ) ) . '" alt=""></span><b>' . esc_html( $i[1] ) . '</b><span class="d">' . esc_html( $i[2] ) . '</span></a>';
	}
	echo '</div>';
}

function ciel_part_cards() {
	return array(
		array( 'neck-shoulder', '肩こり・首', '肩こり・スマホ首に', 'part-neck.jpg' ),
		array( 'waist-back', '腰・背中', '腰痛・ぎっくり腰に', 'part-waist.jpg' ),
		array( 'knees-foot', '膝・足首', '階段のつらさ、捻挫に', 'part-knees.jpg' ),
		array( 'hip', '股関節', '足のつけ根の痛みに', 'part-hip.jpg' ),
		array( 'elbow-wrist', '肘・手首', '物を持つときの痛みに', 'part-elbow.jpg' ),
	);
}

/** トップページのお悩みカード。並びは既存サイトのトップと同じ */
function ciel_concern_cards() {
	return array(
		array( 'neck-shoulder', '肩こり', '長年の肩こりで、あきらめかけている', 'consult.jpg' ),
		array( 'elbow-wrist', '肘の痛み', '何をするにもつらく、痛み止めが手放せない', 'part-elbow.jpg' ),
		array( 'knees-foot', '膝の痛み', '膝が痛くて、外出を控えている', 'part-knees.jpg' ),
		array( 'waist-back', '腰痛', '腰だけでなく、足にかけてしびれる', 'part-waist.jpg' ),
		array( 'neck-shoulder', '首の痛み', 'スマホや長時間のデスクワークで首が痛い', 'part-neck.jpg' ),
		array( 'hip', '股関節の痛み', '足のつけ根がつらく、曲げると痛む', 'part-hip.jpg' ),
	);
}

/** お悩み別ページへのリンク(左メニュー・スマホメニュー用) */
function ciel_part_links() {
	return array(
		'neck-shoulder' => '肩・首の痛み',
		'waist-back'    => '腰痛・背中の痛み',
		'knees-foot'    => '膝の痛み・捻挫',
		'hip'           => '股関節の痛み',
		'elbow-wrist'   => '肘・手首の痛み',
	);
}

function ciel_beauty_cards() {
	$f = ciel_offer_price( 'small-face' );
	$h = ciel_offer_price( 'herb-peeling' );
	return array(
		array( 'small-face', '脳洗浄®', 'ヘッドスパ' . ( $f ? ' ／ 初回 ' . $f . '円' : '' ), 'headspa.jpg' ),
		array( 'herb-peeling', 'ハーブピーリング', '陶肌トリートメント' . ( $h ? ' ／ 初回 ' . $h . '円' : '' ), 'herb.jpg' ),
		array( 'yomogi', 'よもぎ蒸し', '生薬の蒸気で温まる30分', 'yomogi.jpg' ),
	);
}
