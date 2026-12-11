<{foreach from=$lunch|default:array() key=SchoolId item=s}>
    <section class="lunch-school-section" aria-labelledby="lunch_heading_<{$SchoolId|escape}>">
        <div class="lunch-header-bar">
            <h2 id="lunch_heading_<{$SchoolId|escape}>" class="h4 lunch-title">
                <img src="images/groceries.png" alt="" class="lunch-title-icon">
                <span>
                    <{$s.SchoolName|default:''|escape}>
                    <{$period|default:''|escape}>
                    <{if $s.meal.1.MenuTypeName|default:false}>
                        <{$smarty.const._MD_TAD_LUNCH3_MEAL}>
                    <{else}>
                        <{$smarty.const._MD_TAD_LUNCH3_LUNCH}>
                    <{/if}>
                    <{$smarty.const._MD_TAD_LUNCH3_INFO}>
                </span>
            </h2>
            <form action="index.php" method="get" class="lunch-date-form">
                <label for="lunch_period_<{$SchoolId|escape}>" class="visually-hidden"><{$smarty.const._MD_TAD_LUNCH3_SELECT_DATE}></label>
                <input type="text" id="lunch_period_<{$SchoolId|escape}>" name="period" value="<{$period|default:''|escape}>" class="form-control tad-lunch3-date-input" onclick="WdatePicker({onpicking:function(dp){window.location.href='index.php?period=' + encodeURIComponent(dp.cal.getNewDateStr());},dateFmt:'yyyy-MM-dd', startDate:'%y-%M-%d'})" aria-label="<{$smarty.const._MD_TAD_LUNCH3_SELECT_DATE}>">
                <button type="submit" class="btn tad-lunch3-btn"><{$smarty.const._MD_TAD_LUNCH3_QUERY}></button>
            </form>
        </div>

        <{if $s.lunch_error|default:false}>
            <div class="alert alert-danger" role="status">
                <{$s.lunch_error|escape}>
            </div>
        <{elseif $s.meal|default:false}>
            <{if $s.meal.0.MenuTypeName|default:'' != $smarty.const._MD_TAD_LUNCH3_LUNCH}>
                <div id="lunch3Tab_<{$SchoolId|escape}>">
                    <ul class="resp-tabs-list vert">
                        <{foreach from=$s.meal item=m}>
                            <li><{$m.MenuTypeName|default:''|escape}></li>
                        <{/foreach}>
                    </ul>

                    <div class="resp-tabs-container vert">
                        <{foreach from=$s.meal item=m}>
                            <{include file="$xoops_rootpath/modules/tad_lunch3/templates/sub_tad_lunch3_dish.tpl"}>
                        <{/foreach}>
                    </div>
                </div>
            <{else}>
                <{if $s.meal.1.KitchenName|default:false}>
                    <div id="kitchenTab_<{$SchoolId|escape}>">
                        <ul class="resp-tabs-list vert">
                            <{foreach from=$s.meal item=m}>
                                <li><{$m.KitchenName|default:''|escape}></li>
                            <{/foreach}>
                        </ul>

                        <div class="resp-tabs-container vert">
                            <{foreach from=$s.meal item=m}>
                                <{include file="$xoops_rootpath/modules/tad_lunch3/templates/sub_tad_lunch3_dish.tpl"}>
                            <{/foreach}>
                        </div>
                    </div>
                <{else}>
                    <{foreach from=$s.meal item=m}>
                        <{if $m.KitchenName|default:'' != '' && $m.KitchenName|default:'' != $s.SchoolName|default:''}>
                            <h3 class="lunch-kitchen-heading"><{$smarty.const._MD_TAD_LUNCH3_KITCHEN}><{$m.KitchenName|escape}></h3>
                        <{/if}>
                        <{include file="$xoops_rootpath/modules/tad_lunch3/templates/sub_tad_lunch3_dish.tpl"}>
                    <{/foreach}>
                <{/if}>
            <{/if}>
        <{/if}>

        <div class="lunch-actions">
            <a href="https://fatraceschool.k12ea.gov.tw/frontend/search.html?school=<{$SchoolId|default:''|escape:'url'}>&amp;period=<{$period|default:''|escape:'url'}>" target="_blank" rel="noopener noreferrer" class="btn tad-lunch3-btn-outline">
                <{$smarty.const._MD_TAD_LUNCH3_MORE_INFO}>
                <{if $s.SchoolName|default:false}><span class="visually-hidden">（<{$s.SchoolName|escape}>）</span><{/if}>
                <span class="visually-hidden"><{$smarty.const._MD_TAD_LUNCH3_NEW_WINDOW}></span>
            </a>

            <form action="<{$xoops_url}>/modules/tad_lunch3/index.php" method="post" class="d-inline-block">
                <input type="hidden" name="op" value="re_get">
                <input type="hidden" name="SchoolId" value="<{$SchoolId|default:''|escape}>">
                <input type="hidden" name="period" value="<{$period|default:''|escape}>">
                <{$xoops_token|default:''}>
                <button type="submit" class="btn tad-lunch3-btn" aria-label="<{$smarty.const._MD_TAD_LUNCH3_RE_GET}><{if $s.SchoolName|default:false}>（<{$s.SchoolName|escape}>）<{/if}>">
                    <{$smarty.const._MD_TAD_LUNCH3_RE_GET}>
                </button>
            </form>
        </div>
    </section>
<{/foreach}>

<{if $lunch_note|default:false}>
    <div class="tad-lunch3-note" role="note"><{$lunch_note|default:''|escape}></div>
<{/if}>
