<div>
    <{foreach from=$m.dish|default:array() item=d}>
        <{if $d.DishType|default:false}>
            <div style="width:150px;display: inline-block; margin:2px; vertical-align:top; background-color: <{if $d.DishType == $smarty.const._MD_TAD_LUNCH3_MAINDISH}>#7a4a00<{else}>#005a52<{/if}>;">
                <img src="https://fatraceschool.k12ea.gov.tw/dish/pic/<{$d.DishId|default:''|escape:'url'}>" style="width:150px;height:150px;" alt="<{$d.DishName|default:''|escape}>">
                <div style="color:#ffffff;padding:2px;text-align:center;"><{$d.DishType|escape}></div>
                <div style="color:#ffffff;padding:2px;text-align:center;font-size:1.2em;"><{$d.DishName|default:''|escape}></div>
            </div>
        <{/if}>
    <{foreachelse}>
        <div class="alert alert-danger" role="status">
            <p class="h5 mb-0"><{$smarty.const._MD_TAD_LUNCH3_NO_LUNCH}></p>
        </div>
    <{/foreach}>
</div>