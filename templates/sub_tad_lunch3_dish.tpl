<div>
    <{if $m.dish|default:false}>
        <div class="lunch-dish-grid">
            <{foreach from=$m.dish item=d}>
                <{if $d.DishType|default:false}>
                    <article class="lunch-dish-card<{if $d.DishType == $smarty.const._MD_TAD_LUNCH3_MAINDISH}> is-main-dish<{/if}>">
                        <a href="https://fatraceschool.k12ea.gov.tw/dish/pic/<{$d.DishId|default:''|escape:'url'}>" class="lunch-dish-lightbox" data-type="image" data-gallery="lunch_<{$SchoolId|default:''|escape}>" data-title="<{$d.DishType|escape}>：<{$d.DishName|default:''|escape}>" title="<{$d.DishType|escape}>：<{$d.DishName|default:''|escape}>">
                            <img src="https://fatraceschool.k12ea.gov.tw/dish/pic/<{$d.DishId|default:''|escape:'url'}>" class="lunch-dish-img" alt="<{$d.DishName|default:''|escape}>" loading="lazy">
                        </a>
                        <div class="lunch-dish-type"><{$d.DishType|escape}></div>
                        <p class="lunch-dish-name"><{$d.DishName|default:''|escape}></p>
                    </article>
                <{/if}>
            <{/foreach}>
        </div>
    <{else}>
        <div class="alert alert-danger" role="status">
            <p class="h5 mb-0"><{$smarty.const._MD_TAD_LUNCH3_NO_LUNCH}></p>
        </div>
    <{/if}>
</div>