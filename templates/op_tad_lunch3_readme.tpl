<header class="admin-page-header">
    <div>
        <h1 class="admin-page-title"><{$smarty.const._MA_TAD_LUNCH3_STEP}></h1>
        <p class="admin-page-subtitle"><{$smarty.const._MA_TAD_LUNCH3_STEP_SUBTITLE}></p>
    </div>
    <{if $tad_lunch3_mid|default:0}>
        <div class="admin-header-actions">
            <a href="<{$xoops_url}>/modules/system/admin.php?fct=preferences&amp;op=showmod&amp;mod=<{$tad_lunch3_mid|escape:'url'}>" class="btn btn-mod-primary"><{$smarty.const._MA_TAD_LUNCH3_BTN_PREF}></a>
            <a href="<{$xoops_url}>/modules/system/admin.php?fct=blocksadmin&amp;op=list&amp;filter=1&amp;selgen=<{$tad_lunch3_mid|escape:'url'}>" class="btn btn-mod-outline"><{$smarty.const._MA_TAD_LUNCH3_BTN_BLOCKS}></a>
        </div>
    <{/if}>
</header>

<ol id="lunch_readme" class="admin-step-list">
    <li class="admin-step-item">
        <div class="admin-step-body"><{$smarty.const._MA_TAD_LUNCH3_STEP1}></div>
    </li>
    <li class="admin-step-item">
        <div class="admin-step-body">
            <div><{$smarty.const._MA_TAD_LUNCH3_STEP2}></div>
            <div class="admin-step-media"><img src="../images/lunch001.png" alt="<{$smarty.const._MA_TAD_LUNCH3_STEP2_IMG_ALT}>" loading="lazy"></div>
        </div>
    </li>
    <li class="admin-step-item">
        <div class="admin-step-body">
            <div><{$smarty.const._MA_TAD_LUNCH3_STEP3}></div>
            <div class="admin-step-media"><img src="../images/lunch002.png" alt="<{$smarty.const._MA_TAD_LUNCH3_STEP3_IMG_ALT}>" loading="lazy"></div>
        </div>
    </li>
    <li class="admin-step-item">
        <div class="admin-step-body"><{$smarty.const._MA_TAD_LUNCH3_STEP4}></div>
    </li>
    <li class="admin-step-item">
        <div class="admin-step-body"><{$smarty.const._MA_TAD_LUNCH3_STEP5}></div>
    </li>
</ol>
