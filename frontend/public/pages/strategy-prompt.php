<?php declare(strict_types=1); ?>
<div id="tab-strategy-prompt" class="space-y-4<?= ($activeTab === 'strategy-prompt' ? '' : ' hidden') ?>">
  <section class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-4 sm:p-5">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div>
        <h2 class="text-base sm:text-lg font-extrabold tracking-tight text-slate-900">Strategy Development Prompt &amp; Checklist</h2>
        <p class="text-xs text-slate-500 mt-0.5">নতুন স্ট্র্যাটেজি ডেভেলপ করার আগে কী কী বিষয় ঠিক করতে হবে এবং AI-এর জন্য সেভ করা কপিয়াবল মাস্টার প্রম্পট</p>
      </div>
      <button type="button" id="btn-copy-master-prompt" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-xs font-bold text-white shadow-sm whitespace-nowrap">Copy Master Prompt</button>
    </div>
  </section>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
    <!-- Left 5/12: Checklist -->
    <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/90 shadow-sm p-4 sm:p-5 space-y-3 text-xs">
      <h3 class="text-sm font-extrabold text-slate-900 pb-2 border-b border-slate-100">স্ট্র্যাটেজি ডেভেলপ করতে যা যা নিতে হবে</h3>

      <div class="rounded-xl bg-slate-50 border border-slate-200 p-3 space-y-1">
        <div class="text-[10px] font-mono font-bold text-indigo-600">1. IDENTITY &amp; STACK</div>
        <div class="font-bold text-slate-900">পরিচয়, অ্যাসেট ও লাইব্রেরি</div>
        <ul class="list-disc pl-4 text-slate-600 space-y-0.5">
          <li>Strategy Name, Style (<code class="font-mono">Swing / Intraday / Scalping</code>)</li>
          <li>Category (<code class="font-mono">Retail / SMC / Orderflow / Quant / Institutional</code>)</li>
          <li>Target Assets (<code class="font-mono">XAUUSD, BTCUSDm, EURUSD</code>) ও Timeframes</li>
          <li>Library Stack (<code class="font-mono">MetaTrader5, pandas, numpy, lightgbm</code>)</li>
        </ul>
      </div>

      <div class="rounded-xl bg-slate-50 border border-slate-200 p-3 space-y-1">
        <div class="text-[10px] font-mono font-bold text-indigo-600">2. RULE DEFINITIONS (NAME &amp; VALUE)</div>
        <div class="font-bold text-slate-900">সব প্যারামিটারের নির্দিষ্ট নাম ও মান</div>
        <ul class="list-disc pl-4 text-slate-600 space-y-0.5">
          <li>ইন্ডিকেটর পিরিয়ড ও থ্রেশহোল্ড (<code class="font-mono">ADX Max = 25</code>, <code class="font-mono">RSI = 14</code>)</li>
          <li>রিস্ক ও R:R (<code class="font-mono">ATR SL = 1.5x</code>, <code class="font-mono">R:R = 1:1.5</code>)</li>
          <li>গার্ড ও সেশন (<code class="font-mono">Max Spread/SL = 0.15</code>, <code class="font-mono">London/NY</code>)</li>
        </ul>
      </div>

      <div class="rounded-xl bg-emerald-50/60 border border-emerald-200 p-3 space-y-1">
        <div class="text-[10px] font-mono font-bold text-emerald-700">3. FLAT STRATEGY (ZERO AI/ML)</div>
        <div class="font-bold text-slate-900">পিওর রুল-বেজড লজিক</div>
        <ul class="list-disc pl-4 text-slate-700 space-y-0.5">
          <li>Core Hypothesis, Exact BUY &amp; SELL Entry Rules</li>
          <li>Exit / SL / TP Rules &amp; Best/Worst Market Conditions</li>
          <li>Anti-Repainting: অবশ্যই ক্লোজড ক্যান্ডেল <code class="font-mono">iloc[-2]</code> চেক</li>
        </ul>
      </div>

      <div class="rounded-xl bg-indigo-50/60 border border-indigo-200 p-3 space-y-1">
        <div class="text-[10px] font-mono font-bold text-indigo-700">4. OPTIONAL ML UPGRADE</div>
        <div class="font-bold text-slate-900">ভবিষ্যতের AI/ML আপগ্রেড প্ল্যান</div>
        <ul class="list-disc pl-4 text-slate-700 space-y-0.5">
          <li>ML Recommended? (Yes / No)</li>
          <li>Approach (Meta-Labeling / HMM Regime Filter), Features &amp; Expected Impact</li>
        </ul>
      </div>
    </div>

    <!-- Right 7/12: Copyable Saved Prompt -->
    <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/90 shadow-sm p-4 sm:p-5 space-y-3 text-xs">
      <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-slate-100">
        <div>
          <h3 class="text-sm font-extrabold text-slate-900">Master Strategy Development Prompt (Saved)</h3>
          <p class="text-[11px] text-slate-500 mt-0.5">কপি করে যেকোনো চ্যাটে ব্যবহার করুন — চাইলে এডিট করে সেভও করে রাখতে পারবেন</p>
        </div>
        <div class="flex items-center gap-1.5">
          <button type="button" id="btn-save-prompt" class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-[11px] font-bold text-white">Save</button>
          <button type="button" id="btn-reset-prompt" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-[11px] font-semibold text-slate-700">Reset</button>
        </div>
      </div>

      <textarea id="sp-prompt-editor" rows="22" class="w-full rounded-xl bg-slate-900 text-slate-100 p-3.5 font-mono text-[11px] leading-relaxed focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>

      <div class="flex items-center justify-between text-[11px] text-slate-500">
        <span id="sp-save-status">Saved locally</span>
        <button type="button" id="btn-copy-master-prompt-2" class="text-indigo-600 font-bold hover:underline">Copy Prompt &rarr;</button>
      </div>
    </div>
  </div>
</div>
