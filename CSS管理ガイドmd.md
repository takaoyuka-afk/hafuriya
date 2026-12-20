# CSS 管理ガイド — クリーンなコードを維持するために

## デッドコードが生まれる3つのパターン

| パターン | 例 |
|---|---|
| コンポーネントの置き換え時に旧コードを残した | `.rc-voices` → `.rc-voices-v2` に更新したが v1 CSS を削除し忘れ |
| 新スタイル追加時に既存変数を確認しなかった | `#06C755` を直書き（`:root` に `--line-green` があった） |
| メディアクエリを後から追記した | 同じブレークポイントのブロックが2箇所に分散 |

---

## 日常の習慣

### 1. 置き換えたら即削除
コンポーネントを v1 → v2 で更新するとき、HTML の旧 class を消したタイミングで CSS も同時に消す。後回しにすると必ず忘れる。

```
HTML を更新 → 古い class が消えた → CSS も即削除 → デプロイ
```

### 2. 新しい色・値を書く前に `:root` を確認する
`#06C755` と書く前に `Cmd+F` で `:root` を開いて確認。なければそこで定義してから使う。

```css
/* ❌ 直書き */
background: #06C755;

/* ✅ トークンを使う */
background: var(--line-green);  /* :root に --line-green: #06C755 を定義 */
```

### 3. メディアクエリはコンポーネントの直下に書く
ファイル末尾にまとめると同じブレークポイントのブロックが増殖する。

```css
/* ✅ コンポーネントと一緒に管理 */
.card {
  display: grid;
  grid-template-columns: 1fr 1fr;
}

@media (max-width: 680px) {
  .card { grid-template-columns: 1fr; }
}

/* ❌ ファイル末尾にまとめると分散・重複しやすい */
```

### 4. メディアクエリを書く前に「clamp / auto-fit で解決できないか」を先に考える

ほとんどのケースはメディアクエリ不要。

```css
/* ❌ メディアクエリで対応 */
.grid { grid-template-columns: 1fr 1fr; }
@media (max-width: 680px) { .grid { grid-template-columns: 1fr; } }

/* ✅ auto-fit で解決（メディアクエリ不要） */
.grid { grid-template-columns: repeat(auto-fit, minmax(min(300px, 100%), 1fr)); }
```

**判断基準**
- カラム数を画面幅で切り替えたい → `auto-fit minmax`
- フォントサイズを画面幅に合わせたい → `clamp()`
- 要素の表示・非表示を切り替えたい → メディアクエリが必要

---

## CSS カスタムプロパティ（変数）の設計

### `:root` に定義すべきもの

```css
:root {
  /* ブランドカラー */
  --primary: #DF5911;
  --primary-dark: #B8430A;

  /* ニュートラル */
  --black: #282828;
  --gray-700: #4A4A4A;
  --gray-500: #888888;
  --white: #FFFFFF;

  /* 外部サービス */
  --line-green: #06C755;

  /* タイポグラフィ（流体） */
  --text-xs: clamp(.68rem, 1.6vw, .73rem);
  --text-sm: clamp(.78rem, 2vw, .85rem);
  --text-base: clamp(.875rem, 2.4vw, 1rem);

  /* スペーシング（流体） */
  --sp-sm: clamp(.6rem, 2vw, .875rem);
  --sp-md: clamp(.875rem, 2.8vw, 1.25rem);

  /* アニメーション */
  --spring: cubic-bezier(.34, 1.56, .64, 1);
  --transition: .28s cubic-bezier(.4, 0, .2, 1);
}
```

### ページ固有のトークンはそのページの CSS に追加

```css
/* recruit.css の先頭 */
:root {
  --rc-green: #0b993b;
  --rc-green-dark: #087d30;
  --rc-green-pale: rgba(11, 153, 59, .06);
  --rc-green-light: #e5f5ea;
}
```

---

## 大きな修正が入ったときのチェックリスト

- [ ] 削除した HTML class に対応する CSS を削除したか
- [ ] 新しく書いた色・数値は `:root` の変数で代替できないか
- [ ] 追加したメディアクエリと同じブレークポイントが既にファイル内にないか
- [ ] そのメディアクエリは `clamp` / `auto-fit` で置き換えられないか
- [ ] 未使用になったクラスが CSS に残っていないか（元の HTML を確認）

---

## よく使うモダン CSS パターン

### 2カラム → 1カラム（自動）
```css
.grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(min(280px, 100%), 1fr));
  gap: var(--sp-lg);
}
```

### コンテナ幅の制限
```css
.container {
  width: min(100% - 2 * var(--sp-lg), 1200px);
  margin-inline: auto;
}
```

### 流体フォント
```css
/* clamp(最小, 推奨, 最大) */
font-size: clamp(1rem, 3vw, 1.5rem);
```

### スプリングアニメーション
```css
transition: transform .35s var(--spring);
/* var(--spring) = cubic-bezier(.34, 1.56, .64, 1) */
```

### モバイル追従バー
```css
.sticky-bar {
  display: none;
}

@media (max-width: 767px) {
  .sticky-bar {
    display: block;
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    padding-bottom: calc(12px + env(safe-area-inset-bottom)); /* iPhone セーフエリア対応 */
  }
}
```
