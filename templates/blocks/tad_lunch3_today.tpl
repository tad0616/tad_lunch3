<{foreach from=$block.school|default:array() key=SchoolId item=s}>
    <h3 style="<{$block.title_css|default:''|escape}>">
        <img src="<{$xoops_url}>/modules/tad_lunch3/images/groceries.png" alt="">
        <a href="<{$xoops_url}>/modules/tad_lunch3/index.php?period=<{$block.period|default:''|escape:'url'}>">
            <{$s.SchoolName|default:''|escape}>
            <{$block.period|default:''|escape}>
            <{if $s.meal.1.MenuTypeName|default:false}>
                <{$smarty.const._MB_TAD_LUNCH3_MEAL}>
            <{else}>
                <{$smarty.const._MB_TAD_LUNCH3_LUNCH}>
            <{/if}>
            <{$smarty.const._MB_TAD_LUNCH3_INFO}>
        </a>
    </h3>
    <div>
        <{if $block.annotated_text|default:false}>
            <div style="background-color:#f8f9fa;color:#212529;border-left:4px solid #1a4b68;padding:0.5rem 0.75rem;margin-bottom:0.5rem;" role="note"><{$block.annotated_text|escape}></div>
        <{/if}>
        <{if $block.lunch_note|default:false}>
            <div style="background-color:#f8f9fa;color:#212529;border-left:4px solid #1a4b68;padding:0.5rem 0.75rem;margin-bottom:0.5rem;" role="note"><{$block.lunch_note|escape}></div>
        <{/if}>
    </div>

    <{if $s.lunch_error|default:false}>
        <div class="alert alert-danger" role="status">
            <{$s.lunch_error|escape}>
        </div>
    <{elseif $s.meal|default:false}>
        <{if $s.meal.0.MenuTypeName|default:'' != $smarty.const._MB_TAD_LUNCH3_LUNCH}>
            <div id="blockLunch3Tab_<{$SchoolId|escape}>">
                <ul class="resp-tabs-list vert">
                    <{foreach from=$s.meal item=m}>
                        <li><{$m.MenuTypeName|default:''|escape}></li>
                    <{/foreach}>
                </ul>

                <div class="resp-tabs-container vert">
                    <{foreach from=$s.meal item=m}>
                        <{include file="$xoops_rootpath/modules/tad_lunch3/templates/blocks/tad_lunch3_dish.tpl"}>
                    <{/foreach}>
                </div>
            </div>
        <{else}>
            <{if $s.meal.1.KitchenName|default:false}>
                <div id="blockKitchenTab_<{$SchoolId|escape}>">
                    <ul class="resp-tabs-list vert">
                        <{foreach from=$s.meal item=m}>
                            <li><{$m.KitchenName|default:''|escape}></li>
                        <{/foreach}>
                    </ul>

                    <div class="resp-tabs-container vert">
                        <{foreach from=$s.meal item=m}>
                            <{include file="$xoops_rootpath/modules/tad_lunch3/templates/blocks/tad_lunch3_dish.tpl"}>
                        <{/foreach}>
                    </div>
                </div>
            <{else}>
                <{foreach from=$s.meal item=m}>
                    <{if $block.show_kitchen|default:'1' == '1' && $m.KitchenName|default:'' != '' && $m.KitchenName|default:'' != $s.SchoolName|default:''}>
                        <h4><{$smarty.const._MB_TAD_LUNCH3_KITCHEN}><{$m.KitchenName|escape}></h4>
                    <{/if}>
                    <{include file="$xoops_rootpath/modules/tad_lunch3/templates/blocks/tad_lunch3_dish.tpl"}>
                <{/foreach}>
            <{/if}>
        <{/if}>
    <{/if}>
    <p class="mt-2">
        <a href="https://fatraceschool.k12ea.gov.tw/frontend/search.html?school=<{$SchoolId|default:''|escape:'url'}>&amp;period=<{$block.period|default:''|escape:'url'}>" target="_blank" rel="noopener noreferrer">
            <{$smarty.const._MB_TAD_LUNCH3_MORE_INFO}>
            <{if $s.SchoolName|default:false}><span class="visually-hidden">（<{$s.SchoolName|escape}>）</span><{/if}>
            <span class="visually-hidden"><{$smarty.const._MB_TAD_LUNCH3_NEW_WINDOW}></span>
        </a>
    </p>
    <form action="<{$xoops_url}>/modules/tad_lunch3/index.php" method="post" class="d-inline-block mb-2">
        <input type="hidden" name="op" value="re_get">
        <input type="hidden" name="SchoolId" value="<{$SchoolId|default:''|escape}>">
        <input type="hidden" name="period" value="<{$block.period|default:''|escape}>">
        <{$block.xoops_token|default:''}>
        <button type="submit" class="btn btn-sm" style="background-color:#0d47a1;border-color:#0d47a1;color:#ffffff;min-height:44px;min-width:44px;" aria-label="<{$smarty.const._MB_TAD_LUNCH3_RE_GET}><{if $s.SchoolName|default:false}>（<{$s.SchoolName|escape}>）<{/if}>">
            <{$smarty.const._MB_TAD_LUNCH3_RE_GET}>
        </button>
    </form>
<{/foreach}>
