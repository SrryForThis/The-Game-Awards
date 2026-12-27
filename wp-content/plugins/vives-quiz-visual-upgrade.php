<?php
/**
 * Plugin Name: VIVES Quiz Visual Upgrade
 * Description: Gaming challenge presentation; preserves the existing quiz engine and questions.
 * Version: 1.0.0
 */
if (!defined('ABSPATH')) exit;
add_action('wp_footer',function(){
 if(!is_page(397))return;
 ?>
 <style id="vives-quiz-visual-upgrade">
 body.page-id-397 .wp-site-blocks main {background:radial-gradient(ellipse at 50% 12%,#341a1b 0%,#181415 36%,#131313 72%);padding-bottom:40px}
 body.page-id-397 .vgq{position:relative;max-width:920px;margin:32px auto 48px;padding:clamp(20px,4vw,48px);background:linear-gradient(145deg,#232022,#181818 55%);border:1px solid #5b3734;border-radius:22px;box-shadow:0 24px 80px #0005,0 0 42px #e8302010;overflow:hidden}
 body.page-id-397 .vgq:before{content:"";position:absolute;top:0;left:8%;right:8%;height:2px;background:linear-gradient(90deg,transparent,#ff6759,transparent)}
 .vgq .vgq-kicker{font-size:11px!important;letter-spacing:.15em!important;color:#ff8b7f!important;margin:0 0 24px!important}
 .vgq .vgq-meta{align-items:center;font-size:14px!important;font-weight:650;margin-bottom:12px!important;color:#d9d9d9!important}
 .vgq .vgq-count,.vgq .vgq-live-score{display:inline-flex;align-items:center;padding:8px 14px;border:1px solid #4b4141;border-radius:8px;background:#282426}
 .vgq .vgq-live-score{color:#fff!important;background:#482320;border-color:#94443a;font-size:16px}
 .vgq progress{appearance:none;-webkit-appearance:none;width:100%;height:10px!important;border:0;border-radius:999px;background:#393536!important;overflow:hidden;margin:0 0 32px!important}
 .vgq progress::-webkit-progress-bar{background:#393536;border-radius:999px}
 .vgq progress::-webkit-progress-value{background:linear-gradient(90deg,#bd3025,#ff7969);border-radius:999px;transition:width .25s ease}
 .vgq progress::-moz-progress-bar{background:linear-gradient(90deg,#bd3025,#ff7969);border-radius:999px}
 .vgq .vgq-question{font-size:clamp(24px,3vw,34px)!important;letter-spacing:-.025em;line-height:1.28!important;margin:24px 0!important;outline:none!important;overflow-wrap:anywhere}
 .vgq .vgq-options{counter-reset:answer;gap:12px!important}
 .vgq .vgq-choice{counter-increment:answer;position:relative;display:flex!important;align-items:center;gap:13px;font-size:clamp(15px,1.8vw,18px)!important;line-height:1.4;min-height:76px!important;background:#242224;border:1px solid #464143;border-radius:12px!important;padding:14px 16px!important;transition:border-color .18s,background .18s,transform .18s}
 .vgq .vgq-choice:before{content:counter(answer,upper-alpha);display:grid;place-items:center;flex:0 0 32px;height:32px;background:#353133;border:1px solid #565052;border-radius:8px;color:#ddd;font-size:13px;font-weight:800}
 .vgq .vgq-choice:not(:disabled):hover{background:#362526;border-color:#ff6759;transform:translateY(-2px)}
 .vgq button:focus-visible{outline:2px solid #ff9a8f!important;outline-offset:3px}
 .vgq .vgq-choice.vgq-right{background:#163b2a!important;border-color:#65cf94!important;color:#edfff3!important}
 .vgq .vgq-choice.vgq-right:before{content:"✓";background:#266845;border-color:#65cf94;color:white}
 .vgq .vgq-choice.vgq-wrong{background:#4b2224!important;border-color:#f47572!important;color:#fff0ef!important}
 .vgq .vgq-choice.vgq-wrong:before{content:"×";background:#913b38;border-color:#f47572;color:white}
 .vgq .vgq-feedback{font-size:15px!important;margin:20px 0 16px!important;min-height:24px}
 .vgq .vgq-primary{background:linear-gradient(110deg,#c83226,#e83f30)!important;border:1px solid #f26456!important;border-radius:10px!important;padding:14px 24px!important;box-shadow:0 5px 18px #e8302020;transition:transform .18s}
 .vgq .vgq-primary:not(:disabled):hover{transform:translateY(-2px)}
 .vgq .vgq-primary:disabled{background:#302829!important;border-color:#4c3b39!important;color:#a89c9a!important;opacity:1!important;box-shadow:none}
 .vgq .vgq-result{padding:24px 0!important}
 .vgq .vgq-score{display:table;margin:20px auto!important;background:#392321;border:2px solid #e85547;border-radius:24px;padding:12px 30px;box-shadow:0 0 36px #e8302020;font-variant-numeric:tabular-nums}
 @media(max-width:600px){body.page-id-397 .vgq{border-radius:16px;margin:20px auto;padding:20px}.vgq .vgq-options{grid-template-columns:1fr!important}.vgq .vgq-choice{min-height:60px!important}.vgq .vgq-primary{width:100%}.vgq .vgq-meta{gap:6px}}
 @media(prefers-reduced-motion:reduce){.vgq *{transition:none!important;transform:none!important}}
 </style>
 <?php
},99);
