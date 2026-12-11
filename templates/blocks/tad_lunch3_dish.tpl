<div>
    <{if $m.dish|default:false}>
        <{if $block.options.4|default:'0' != 1}>
            <div class="lunch-dish-grid" style="grid-template-columns: repeat(auto-fill, minmax(<{$block.options.0|default:'150px'|escape}>, 1fr));">
                <{foreach from=$m.dish item=d}>
                    <{if $d.DishType|default:false}>
                        <article class="lunch-dish-card<{if $d.DishType == $smarty.const._MB_TAD_LUNCH3_MAINDISH}> is-main-dish<{/if}>" style="--dish-bg: <{if $d.DishType == $smarty.const._MB_TAD_LUNCH3_MAINDISH}><{$block.options.5|default:'#7a4a00'|escape}><{else}><{$block.options.6|default:'#0f5257'|escape}><{/if}>;">
                            <a href="https://fatraceschool.k12ea.gov.tw/dish/pic/<{$d.DishId|default:''|escape:'url'}>" class="lunch-dish-lightbox" data-type="image" data-gallery="block_lunch_<{$SchoolId|default:''|escape}>" data-title="<{$d.DishType|escape}>：<{$d.DishName|default:''|escape}>" title="<{$d.DishType|escape}>：<{$d.DishName|default:''|escape}>">
                                <img src="https://fatraceschool.k12ea.gov.tw/dish/pic/<{$d.DishId|default:''|escape:'url'}>" class="lunch-dish-img" style="height:<{$block.options.1|default:'150px'|escape}>;" alt="<{$d.DishName|default:''|escape}>" loading="lazy">
                            </a>
                            <div class="lunch-dish-type" style="<{$block.options.2|default:''|escape}>"><{$d.DishType|escape}></div>
                            <p class="lunch-dish-name" style="<{$block.options.3|default:''|escape}>"><{$d.DishName|default:''|escape}></p>
                        </article>
                    <{/if}>
                <{/foreach}>
            </div>
        <{else}>
            <div class="lunch-dish-stack">
                <{foreach from=$m.dish item=d}>
                    <{if $d.DishType|default:false}>
                        <article class="lunch-dish-card-vertical" style="--dish-bg: <{if $d.DishType == $smarty.const._MB_TAD_LUNCH3_MAINDISH}><{$block.options.5|default:'#7a4a00'|escape}><{else}><{$block.options.6|default:'#0f5257'|escape}><{/if}>;">
                            <a href="https://fatraceschool.k12ea.gov.tw/dish/pic/<{$d.DishId|default:''|escape:'url'}>" class="lunch-dish-lightbox" data-type="image" data-gallery="block_lunch_<{$SchoolId|default:''|escape}>" data-title="<{$d.DishType|escape}>：<{$d.DishName|default:''|escape}>" title="<{$d.DishType|escape}>：<{$d.DishName|default:''|escape}>">
                                <img src="https://fatraceschool.k12ea.gov.tw/dish/pic/<{$d.DishId|default:''|escape:'url'}>" class="lunch-dish-img-fixed" style="width:<{$block.options.0|default:'150px'|escape}>;height:<{$block.options.1|default:'150px'|escape}>;" alt="<{$d.DishName|default:''|escape}>" loading="lazy">
                            </a>
                            <div class="lunch-dish-meta">
                                <div style="color:#ffffff;<{$block.options.2|default:''|escape}>"><{$d.DishType|escape}></div>
                                <p class="mb-0 fw-bold" style="color:#ffffff;<{$block.options.3|default:''|escape}>"><{$d.DishName|default:''|escape}></p>
                            </div>
                        </article>
                    <{/if}>
                <{/foreach}>
            </div>
        <{/if}>
    <{else}>
        <div class="alert alert-danger" role="status">
            <p class="h5 mb-0"><{$smarty.const._MB_TAD_LUNCH3_NO_LUNCH}></p>
        </div>
    <{/if}>
</div>