<?php
use XoopsModules\Tadtools\EasyResponsiveTabs;
use XoopsModules\Tadtools\GLightbox;
use XoopsModules\Tadtools\MColorPicker;
use XoopsModules\Tadtools\TadDataCenter;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_lunch3\Tools;

if (!class_exists('XoopsModules\Tadtools\TadDataCenter')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (!class_exists('XoopsModules\Tad_lunch3\Tools')) {
    require XOOPS_ROOT_PATH . '/modules/tad_lunch3/preloads/autoloader.php';
}

//區塊主函式 (tad_lunch3_today)
function tad_lunch3_today($options)
{

    $TadLunch3ModuleConfig = Utility::getXoopsModuleConfig('tad_lunch3');

    $schoolIdCfg         = (string) ($TadLunch3ModuleConfig['SchoolId'] ?? '');
    $SchoolIdArr         = array_values(array_filter(array_map('trim', explode(';', $schoolIdCfg)), static fn($v) => '' !== $v));
    $block['lunch_note'] = (string) ($TadLunch3ModuleConfig['lunch_note'] ?? '');

    $TadDataCenter = new TadDataCenter('tad_lunch3');

    $block['options'] = $options;

    $period          = date('Y-m-d');
    $block['period'] = $period;
    $block['school'] = [];

    $opt7       = (string) ($options[7] ?? '');
    $school_arr = array_values(array_filter(array_map('trim', explode(',', $opt7)), static fn($v) => '' !== $v));

    $same_id = array_intersect($SchoolIdArr, $school_arr);
    if (empty($same_id)) {
        $school_arr = $SchoolIdArr;
    }

    $i = 0;
    foreach ($school_arr as $SchoolId) {
        if (empty($SchoolId)) {
            continue;
        }

        $TadDataCenter->set_col('SchoolId', $SchoolId);
        $data = $TadDataCenter->getData($period);

        if (isset($data[$period][0]) && false !== mb_strpos((string) $data[$period][0], 'BatchDataId')) {
            $decoded                    = json_decode((string) $data[$period][0], true);
            $block['school'][$SchoolId] = is_array($decoded) ? $decoded : [];
        } else {
            $json1 = Tools::get_lunch_content("https://fatraceschool.k12ea.gov.tw/school/{$SchoolId}");
            if ($json1) {
                $school                     = json_decode($json1, true);
                $block['school'][$SchoolId] = (is_array($school) && isset($school['data']) && is_array($school['data'])) ? $school['data'] : [];

                $json2 = Tools::get_lunch_content("https://fatraceschool.k12ea.gov.tw/offered/meal?SchoolId={$SchoolId}&period={$period}&KitchenId=all");
                if ($json2) {
                    $meal = json_decode($json2, true);
                    if (is_array($meal) && !empty($meal['data']) && is_array($meal['data'])) {
                        $block['school'][$SchoolId]['meal'] = $meal['data'];

                        $j = 0;
                        foreach ($meal['data'] as $m) {
                            $batchId                                        = $m['BatchDataId'] ?? '';
                            $json3                                          = Tools::get_lunch_content("https://fatraceschool.k12ea.gov.tw/dish?BatchDataId={$batchId}");
                            $dish                                           = $json3 ? json_decode($json3, true) : null;
                            $block['school'][$SchoolId]['meal'][$j]['dish'] = (is_array($dish) && isset($dish['data']) && is_array($dish['data'])) ? $dish['data'] : [];
                            $j++;
                        }

                        $TadDataCenter->saveCustomData([$period => json_encode($block['school'][$SchoolId], 256)]);
                        $i++;
                    } else {
                        // $block['school'][$SchoolId]['lunch_error'] = $lunch_error = _MB_TAD_LUNCH3_UNABLE_TO_PARSE . "https://fatraceschool.k12ea.gov.tw/offered/meal?SchoolId={$SchoolId}&period={$period}&KitchenId=all";
                        $block['school'][$SchoolId]['lunch_error'] = $lunch_error = _MB_TAD_LUNCH3_NO_LUNCH;
                        $TadDataCenter->saveCustomData([$period => $lunch_error]);
                    }
                } else {
                    $block['school'][$SchoolId]['lunch_error'] = $lunch_error = _MB_TAD_LUNCH3_NO_RESPONSE . "https://fatraceschool.k12ea.gov.tw/offered/meal?SchoolId={$SchoolId}&period={$period}&KitchenId=all";
                    $TadDataCenter->saveCustomData([$period => $lunch_error]);
                }
            } else {
                $block['school'][$SchoolId]['lunch_error'] = $lunch_error = _MB_TAD_LUNCH3_NO_RESPONSE . "https://fatraceschool.k12ea.gov.tw/school/{$SchoolId}";
                $TadDataCenter->saveCustomData([$period => $lunch_error]);
            }
        }
        if (!empty($options[8])) {
            $block['school'][$SchoolId]['SchoolName'] = $options[8];
        }

        $safeId          = preg_replace('/[^A-Za-z0-9_-]/', '', $SchoolId);
        $responsive_tabs = new EasyResponsiveTabs("#blockLunch3Tab_{$safeId}");
        $responsive_tabs->render();
        $kitchenTab = new EasyResponsiveTabs("#blockKitchenTab_{$safeId}");
        $kitchenTab->render();
    }

    $block['title_css']      = (string) ($options[9] ?? '');
    $block['show_kitchen']   = (string) ($options[10] ?? '1');
    $block['annotated_text'] = (string) ($options[11] ?? '');
    $block['xoops_token']    = isset($GLOBALS['xoopsSecurity']) ? $GLOBALS['xoopsSecurity']->getTokenHTML() : '';

    if (isset($GLOBALS['xoTheme']) && is_object($GLOBALS['xoTheme'])) {
        $cssPath = dirname(__DIR__) . '/css/module.css';
        $cssVer  = file_exists($cssPath) ? filemtime($cssPath) : 1;
        $GLOBALS['xoTheme']->addStylesheet("modules/tad_lunch3/css/module.css?v={$cssVer}");
    }

    if (class_exists(GLightbox::class)) {
        $glightbox = new GLightbox('.lunch-dish-lightbox');
        $glightbox->set_type('image');
        $glightbox->render(false);
    }

    return $block;
}

//{"result":1,"message":"Get School successful","data":{"SchoolId":64736598,"SchoolName":"臺南市安南區安南國民中學","ConuntyId":33,"AreaId":131581,"SchoolType":3}}

// $meal = array(
//     'result'  => 1,
//     'message' => 'Get Offering Meal successful',
//     'data'    => array(
//         0 => array(
//             'BatchDataId'    => '1524811959171670',
//             'KitchenId'      => 4214,
//             'KitchenName'    => '臺南市中西區進學國民小學',
//             'SchoolId'       => 64736562,
//             'SchoolName'     => '臺南市中西區進學國民小學',
//             'MenuDate'       => '2018/05/10',
//             'MenuType'       => 1,
//             'MenuTypeName'   => '午餐',
//             'UploadDateTime' => '2018-04-27T06:52:39.000Z',
//             'TypeGrains'     => '4.9',
//             'TypeOil'        => '7.0',
//             'TypeVegetable'  => '1.0',
//             'TypeMilk'       => '0.0',
//             'TypeFruit'      => '0.0',
//             'TypeMeatBeans'  => '2.9',
//             'Calorie'        => '716.0',
//         ),
//     ),
// );

// $dish = array (
//     'result' => 1,
//     'message' => 'Get Dish successful',
//     'data' =>
//     array (
//       0 =>
//       array (
//         'DishBatchDataId' => '1524811959171649',
//         'BatchDataId' => '1524811959171648',
//         'DishName' => '紅燒豬肉麵',
//         'DishType' => '主食',
//         'DishId' => '1454634026403559',
//         'UpdateDateTime' => '2018-04-27T06:52:39.000Z',
//         'DishOrder' => 10,
//         'KitchenId' => 4214,
//         'PicturePath' => '',
//       ),
//       1 =>
//       array (
//         'DishBatchDataId' => '1524811959171651',
//         'BatchDataId' => '1524811959171648',
//         'DishName' => '白煮蛋',
//         'DishType' => '主菜',
//         'DishId' => '1409533595285836',
//         'UpdateDateTime' => '2018-04-27T06:52:39.000Z',
//         'DishOrder' => 12,
//         'KitchenId' => 4214,
//         'PicturePath' => '',
//       ),
//       2 =>
//       array (
//         'DishBatchDataId' => '1524811959171652',
//         'BatchDataId' => '1524811959171648',
//         'DishName' => '奶皇包',
//         'DishType' => '副菜',
//         'DishId' => '1424070947225048',
//         'UpdateDateTime' => '2018-04-27T06:52:39.000Z',
//         'DishOrder' => 16,
//         'KitchenId' => 4214,
//         'PicturePath' => '',
//       ),
//       3 =>
//       array (
//         'DishBatchDataId' => '1524811959171650',
//         'BatchDataId' => '1524811959171648',
//         'DishName' => '國信鮮奶',
//         'DishType' => '附餐',
//         'DishId' => '1476148118375403',
//         'UpdateDateTime' => '2018-04-27T06:52:39.000Z',
//         'DishOrder' => 24,
//         'KitchenId' => 4214,
//         'PicturePath' => '',
//       ),
//       4 =>
//       array (
//         'DishBatchDataId' => '1525056655197623',
//         'BatchDataId' => '1524811959171648',
//         'DishName' => '調味料',
//         'DishId' => '1409533594285701',
//         'UpdateDateTime' => '2018-04-30T02:50:55.000Z',
//         'DishOrder' => 999,
//         'KitchenId' => 4214,
//         'PicturePath' => '',
//       ),
//     ),
//   )

//區塊編輯函式 (tad_lunch3_today_edit)
function tad_lunch3_today_edit($options)
{
    $MColorPicker = new MColorPicker('.color-picker');
    $MColorPicker->render('bootstrap');

    $opt0  = htmlspecialchars((string) ($options[0] ?? '150px'), ENT_QUOTES, 'UTF-8');
    $opt1  = htmlspecialchars((string) ($options[1] ?? '150px'), ENT_QUOTES, 'UTF-8');
    $opt2  = htmlspecialchars((string) ($options[2] ?? 'font-size: 1rem;'), ENT_QUOTES, 'UTF-8');
    $opt3  = htmlspecialchars((string) ($options[3] ?? 'font-size: 0.8rem;'), ENT_QUOTES, 'UTF-8');
    $opt4  = (string) ($options[4] ?? '0');
    $opt5  = htmlspecialchars((string) ($options[5] ?? '#7a4a00'), ENT_QUOTES, 'UTF-8');
    $opt6  = htmlspecialchars((string) ($options[6] ?? '#005a52'), ENT_QUOTES, 'UTF-8');
    $opt7  = (string) ($options[7] ?? '');
    $opt7h = htmlspecialchars($opt7, ENT_QUOTES, 'UTF-8');
    $opt8  = htmlspecialchars((string) ($options[8] ?? ''), ENT_QUOTES, 'UTF-8');
    $opt9  = htmlspecialchars((string) ($options[9] ?? 'font-size:1.3rem;'), ENT_QUOTES, 'UTF-8');
    $opt10 = (string) ($options[10] ?? '1');
    $opt11 = htmlspecialchars((string) ($options[11] ?? ''), ENT_QUOTES, 'UTF-8');

    $opt = block_schoolid($opt7);

    //"直式或橫式"預設值
    $checked_4_0 = ('0' === $opt4) ? 'checked' : '';
    $checked_4_1 = ('1' === $opt4) ? 'checked' : '';
    //"是否顯示供應商？"預設值
    $checked_10_0 = ('0' === $opt10) ? 'checked' : '';
    $checked_10_1 = ('0' !== $opt10) ? 'checked' : '';

    $form = "
    <style>
    .color-picker {
        width: 80%;
        display: inline-block;
    }
    </style>
    {$opt['js']}
    <ol class='my-form'>
        <li class='my-row'>
            <label class='my-label' for='tad_lunch3_opt_0'>" . _MB_TAD_LUNCH3_TODAY_OPT0 . "</label>
            <div class='my-content'>
                <input type='text' id='tad_lunch3_opt_0' class='my-input' name='options[0]' value='{$opt0}' size='6'>
            </div>
        </li>
        <li class='my-row'>
            <label class='my-label' for='tad_lunch3_opt_1'>" . _MB_TAD_LUNCH3_TODAY_OPT1 . "</label>
            <div class='my-content'>
                <input type='text' id='tad_lunch3_opt_1' class='my-input' name='options[1]' value='{$opt1}' size='6'>
            </div>
        </li>
        <li class='my-row'>
            <label class='my-label' for='tad_lunch3_opt_2'>" . _MB_TAD_LUNCH3_TODAY_OPT2 . "</label>
            <div class='my-content'>
                <input type='text' id='tad_lunch3_opt_2' class='my-input' name='options[2]' value='{$opt2}' size='100'>
            </div>
        </li>
        <li class='my-row'>
            <label class='my-label' for='tad_lunch3_opt_3'>" . _MB_TAD_LUNCH3_TODAY_OPT3 . "</label>
            <div class='my-content'>
                <input type='text' id='tad_lunch3_opt_3' class='my-input' name='options[3]' value='{$opt3}' size='100'>
            </div>
        </li>
        <li class='my-row'>
            <fieldset class='border-0 p-0 m-0 d-contents'>
                <legend class='my-label fs-6 mb-0'>" . _MB_TAD_LUNCH3_TODAY_OPT4 . "</legend>
                <div class='my-content'>
                    <label for='tad_lunch3_opt_4_0' class='me-2'><input type='radio' id='tad_lunch3_opt_4_0' name='options[4]' value='0' $checked_4_0> " . _MB_TAD_LUNCH3_HORIZONTAL . "</label>
                    <label for='tad_lunch3_opt_4_1'><input type='radio' id='tad_lunch3_opt_4_1' name='options[4]' value='1' $checked_4_1> " . _MB_TAD_LUNCH3_VERTICAL . "</label>
                </div>
            </fieldset>
        </li>
        <li class='my-row'>
            <label class='my-label' for='tad_lunch3_opt_5'>" . _MB_TAD_LUNCH3_TODAY_OPT5 . "</label>
            <div class='my-content'>
                <div class='input-group'>
                    <input type='text' id='tad_lunch3_opt_5' class='my-input color-picker' data-hex='true' name='options[5]' value='{$opt5}' size='8'>
                </div>
            </div>
        </li>
        <li class='my-row'>
            <label class='my-label' for='tad_lunch3_opt_6'>" . _MB_TAD_LUNCH3_TODAY_OPT6 . "</label>
            <div class='my-content'>
                <div class='input-group'>
                    <input type='text' id='tad_lunch3_opt_6' class='my-input color-picker' data-hex='true' name='options[6]' value='{$opt6}' size='8'>
                </div>
            </div>
        </li>
        <li class='my-row'>
            <fieldset class='border-0 p-0 m-0 d-contents'>
                <legend class='my-label fs-6 mb-0'>" . _MB_TAD_LUNCH3_TODAY_OPT7 . "</legend>
                <div class='my-content'>
                    {$opt['form']}
                    <input type='hidden' name='options[7]' id='bb' value='{$opt7h}'>
                    <span class='my-help'><a href='" . XOOPS_URL . "/modules/system/admin.php?fct=preferences&amp;op=showmod&amp;mod={$opt['mid']}'>" . _MB_TAD_LUNCH3_TODAY_OPT7_TXT . "</a></span>
                </div>
            </fieldset>
        </li>
        <li class='my-row'>
            <label class='my-label' for='tad_lunch3_opt_8'>" . _MB_TAD_LUNCH3_TODAY_OPT8 . "</label>
            <div class='my-content'>
                <input type='text' id='tad_lunch3_opt_8' class='my-input' name='options[8]' value='{$opt8}'>
            </div>
        </li>
        <li class='my-row'>
            <label class='my-label' for='tad_lunch3_opt_9'>" . _MB_TAD_LUNCH3_TODAY_OPT9 . "</label>
            <div class='my-content'>
                <input type='text' id='tad_lunch3_opt_9' class='my-input' name='options[9]' value='{$opt9}' size='100'>
            </div>
        </li>
        <li class='my-row'>
            <fieldset class='border-0 p-0 m-0 d-contents'>
                <legend class='my-label fs-6 mb-0'>" . _MB_TAD_LUNCH3_TODAY_OPT10 . "</legend>
                <div class='my-content'>
                    <label for='tad_lunch3_opt_10_0' class='me-2'><input type='radio' id='tad_lunch3_opt_10_0' name='options[10]' value='0' $checked_10_0> " . _NO . "</label>
                    <label for='tad_lunch3_opt_10_1'><input type='radio' id='tad_lunch3_opt_10_1' name='options[10]' value='1' $checked_10_1> " . _YES . "</label>
                </div>
            </fieldset>
        </li>
        <li class='my-row'>
            <label class='my-label' for='tad_lunch3_opt_11'>" . _MB_TAD_LUNCH3_TODAY_OPT11 . "</label>
            <div class='my-content'>
                <input type='text' id='tad_lunch3_opt_11' class='my-input' name='options[11]' value='{$opt11}' size='100'>
            </div>
        </li>
    </ol>";

    return $form;
}

//取得所有類別標題
if (!function_exists('block_schoolid')) {
    function block_schoolid($selected = '')
    {
        $TadLunch3ModuleConfig = Utility::getXoopsModuleConfig('tad_lunch3');
        $schoolIdCfg           = (string) ($TadLunch3ModuleConfig['SchoolId'] ?? '');
        $SchoolIdArr           = array_values(array_filter(array_map('trim', explode(';', $schoolIdCfg)), static fn($v) => '' !== $v));
        $sc                    = [];
        if (!empty($selected)) {
            $sc = array_map('trim', explode(',', (string) $selected));
        }

        $moduleHandler = xoops_getHandler('module');
        $modObj        = $moduleHandler ? $moduleHandler->getByDirname('tad_lunch3') : null;
        $mid           = $modObj ? (int) $modObj->getVar('mid') : 0;

        $js = '<script>
            function bbv(){
                var arr = [];
                var boxes = document.querySelectorAll("input.bbv");
                for (var i = 0; i < boxes.length; i++) {
                    if (boxes[i].checked) {
                        arr.push(boxes[i].value);
                    }
                }
                document.getElementById("bb").value = arr.join(",");
            }
            </script>';
        $option = '';
        foreach ($SchoolIdArr as $idx => $schoolid) {
            $safeVal = htmlspecialchars($schoolid, ENT_QUOTES, 'UTF-8');
            $elemId  = 'c_school_' . $idx;
            $checked = in_array($schoolid, $sc, true) ? 'checked' : '';
            $option .= "<span style='white-space:nowrap;'><input type='checkbox' id='{$elemId}' value='{$safeVal}' class='bbv' onchange='bbv()' {$checked}><label for='{$elemId}'>{$safeVal}</label></span> ";
        }

        $main['js']   = $js;
        $main['form'] = $option;
        $main['mid']  = $mid;

        return $main;
    }
}
