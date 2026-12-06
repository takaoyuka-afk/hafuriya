# お客様の声 イラスト選定ガイド

## 方針

性別・年代ごとに個別イラストを用意するのではなく、**2〜3種類に絞って使い回す**と統一感が出て管理も楽。

例：女性用・男性用・ニュートラル用 の3種

---

## おすすめ素材サイト

### 1. Loose Drawing（最推奨）
**https://loosedrawing.com**

- 日本発のミニマル線画。はふり屋の和の雰囲気に最も合う
- 人物・ライフスタイル系イラストが豊富
- 商用利用無料・クレジット不要
- SVG／PNG 両対応

**使い方**：サイトからSVGをダウンロード → `public/images/avatars/` に配置 → voice.astro で参照

---

### 2. unDraw
**https://undraw.co**

- ダウンロード時にブランドカラー（`#20b2aa`）を入力すると自動で色が合う
- フラットでモダン。Loose Drawingより西洋寄りのタッチ
- 商用利用無料・クレジット不要
- SVGのみ

---

### 3. Storyset
**https://storyset.com**

- 人物イラストのバリエーションが多い
- アニメーション版もある（今回は不要）
- 無料利用はアトリビューション（クレジット表記）が必要

---

## 実装手順（決定後）

1. 素材をダウンロードして `public/images/avatars/` に配置
   ```
   public/
   └── images/
       └── avatars/
           ├── female.svg
           ├── male.svg
           └── neutral.svg   ← 必要なら
   ```

2. `voice.astro` の `<div class="voice-avatar">` 内のSVGを `<img>` タグに差し替え
   ```html
   <img src="/images/avatars/female.svg" alt="" class="voice-avatar-img" />
   ```

3. CSSはほぼそのまま使える（`.voice-avatar` のサイズ指定が生きる）

---

## クライアントへの確認事項

- [ ] タッチ（線画 or フラット）どちらが好みか
- [ ] 女性用・男性用の2種類で良いか、それとも統一1種類か
- [ ] SVGのカラーをティール（#20b2aa）に合わせるか、モノクロ・ベージュ系にするか
