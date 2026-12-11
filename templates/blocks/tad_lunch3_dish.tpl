<div>
    <{foreach from=$m.dish|default:array() item=d}>
        <{if $d.DishType|default:false}>
            <div style="<{if $block.options.4|default:'0' != 1}>width:<{$block.options.0|default:'150px'|escape}>;display: inline-block;vertical-align:top;<{else}>width:100%;<{/if}> margin:2px; background-color: <{if $d.DishType == $smarty.const._MB_TAD_LUNCH3_MAINDISH}><{$block.options.5|default:'#7a4a00'|escape}><{else}><{$block.options.6|default:'#005a52'|escape}><{/if}>;">
                <img src="https://fatraceschool.k12ea.gov.tw/dish/pic/<{$d.DishId|default:''|escape:'url'}>" style="width:<{$block.options.0|default:'150px'|escape}>;height:<{$block.options.1|default:'150px'|escape}>;" alt="<{$d.DishName|default:''|escape}>">
                <{if $block.options.4|default:'0' != 1}>
                    <div style="color:#ffffff;padding:2px;text-align:center;<{$block.options.2|default:''|escape}>"><{$d.DishType|escape}></div>
                    <div style="color:#ffffff;padding:2px;text-align:center;<{$block.options.3|default:''|escape}>"><{$d.DishName|default:''|escape}></div>
                <{else}>
                <div style="display: inline-block;">
                    <div style="color:#ffffff;padding:2px;<{$block.options.2|default:''|escape}>"><{$d.DishType|escape}></div>
                    <div style="color:#ffffff;padding:2px;<{$block.options.3|default:''|escape}>"><{$d.DishName|default:''|escape}></div>
                </div>
                <{/if}>
            </div>
        <{/if}>
    <{foreachelse}>
        <div class="alert alert-danger" role="status">
            <p class="h5 mb-0"><{$smarty.const._MB_TAD_LUNCH3_NO_LUNCH}></p>
        </div>
    <{/foreach}>
</div>