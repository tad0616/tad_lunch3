<?php
use Xmf\Request;
use XoopsModules\Tadtools\EasyResponsiveTabs;
use XoopsModules\Tadtools\GLightbox;
use XoopsModules\Tadtools\TadDataCenter;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_lunch3\Tools;
/*-----------引入檔案區--------------*/
require __DIR__ . '/header.php';
$xoopsOption['template_main'] = 'tad_lunch3_index.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';

/*-----------執行動作判斷區----------*/
$op       = Request::getString('op');
$SchoolId = Request::getString('SchoolId');
$period   = Request::getString('period', date('Y-m-d'));
if (empty($period) || !validateDate($period)) {
    $period = date('Y-m-d');
}

switch ($op) {

    case 're_get':
        if ('POST' !== ($_SERVER['REQUEST_METHOD'] ?? '')) {
            redirect_header('index.php?period=' . urlencode($period), 3, _NOPERM);
        }
        if (!$GLOBALS['xoopsSecurity']->check()) {
            redirect_header('index.php?period=' . urlencode($period), 3, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()));
        }
        re_get($SchoolId, $period);
        header('location: index.php?period=' . urlencode($period));
        exit;

    default:
        tad_lunch3_list($period);
        $op = 'tad_lunch3_list';
        break;

}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu, false, $interface_icon));
$xoopsTpl->assign('now_op', $op);
$xoopsTpl->assign('xoops_token', $GLOBALS['xoopsSecurity']->getTokenHTML());
if (class_exists(GLightbox::class)) {
    $glightbox = new GLightbox('.lunch-dish-lightbox');
    $glightbox->set_type('image');
    $glightbox->render(false);
}
$cssPath = __DIR__ . '/css/module.css';
$cssVer  = file_exists($cssPath) ? filemtime($cssPath) : 1;
$xoTheme->addStylesheet("modules/tad_lunch3/css/module.css?v={$cssVer}");
require_once XOOPS_ROOT_PATH . '/footer.php';
/*-----------功能函數區--------------*/

function tad_lunch3_list($period = '')
{
    global $xoopsTpl, $xoopsModuleConfig, $xoTheme;
    $xoTheme->addScript('modules/tadtools/My97DatePicker/WdatePicker.js');
    $TadDataCenter = new TadDataCenter('tad_lunch3');
    if (empty($period) || !validateDate($period)) {
        $period = date('Y-m-d');
    }
    $xoopsTpl->assign('period', $period);

    $schoolIdCfg = (string) ($xoopsModuleConfig['SchoolId'] ?? '');
    $SchoolIdArr = array_values(array_filter(array_map('trim', explode(';', $schoolIdCfg)), static fn($v) => '' !== $v));
    $lunch_note  = (string) ($xoopsModuleConfig['lunch_note'] ?? '');
    $xoopsTpl->assign('lunch_note', $lunch_note);

    $i           = 0;
    $lunch_error = '';
    $lunch       = [];

    foreach ($SchoolIdArr as $SchoolId) {
        $TadDataCenter->set_col('SchoolId', $SchoolId);
        $data = $TadDataCenter->getData($period);

        if (isset($data[$period][0]) && false !== mb_strpos((string) $data[$period][0], 'BatchDataId')) {
            $decoded = json_decode((string) $data[$period][0], true);
            $lunch[$SchoolId] = is_array($decoded) ? $decoded : [];
        } else {
            $json = Tools::get_lunch_content("https://fatraceschool.k12ea.gov.tw/school/{$SchoolId}");
            if ($json) {
                $school           = json_decode($json, true);
                $lunch[$SchoolId] = (is_array($school) && isset($school['data']) && is_array($school['data'])) ? $school['data'] : [];

                $json = Tools::get_lunch_content("https://fatraceschool.k12ea.gov.tw/offered/meal?SchoolId={$SchoolId}&period={$period}&KitchenId=all");
                if ($json) {
                    $meal = json_decode($json, true);
                    if (is_array($meal) && !empty($meal['data']) && is_array($meal['data'])) {
                        $lunch[$SchoolId]['meal'] = $meal['data'];

                        $j = 0;
                        foreach ($meal['data'] as $m) {
                            $batchId                              = $m['BatchDataId'] ?? '';
                            $json                                 = Tools::get_lunch_content("https://fatraceschool.k12ea.gov.tw/dish?BatchDataId={$batchId}");
                            $dish                                 = $json ? json_decode($json, true) : null;
                            $lunch[$SchoolId]['meal'][$j]['dish'] = (is_array($dish) && isset($dish['data']) && is_array($dish['data'])) ? $dish['data'] : [];
                            $j++;
                        }

                        $TadDataCenter->saveCustomData([$period => json_encode($lunch[$SchoolId], 256)]);
                        $i++;
                    } else {
                        // $lunch[$SchoolId]['lunch_error'] = $lunch_error = _MD_TAD_LUNCH3_UNABLE_TO_PARSE . "https://fatraceschool.k12ea.gov.tw/offered/meal?SchoolId={$SchoolId}&period={$period}&KitchenId=all";
                        $lunch[$SchoolId]['lunch_error'] = $lunch_error = _MD_TAD_LUNCH3_NO_LUNCH;
                        $TadDataCenter->saveCustomData([$period => $lunch_error]);
                    }
                } else {
                    $lunch[$SchoolId]['lunch_error'] = $lunch_error = _MD_TAD_LUNCH3_NO_RESPONSE . "https://fatraceschool.k12ea.gov.tw/offered/meal?SchoolId={$SchoolId}&period={$period}&KitchenId=all";
                    $TadDataCenter->saveCustomData([$period => $lunch_error]);
                }
            } else {
                $lunch[$SchoolId]['lunch_error'] = $lunch_error = _MD_TAD_LUNCH3_NO_RESPONSE . "https://fatraceschool.k12ea.gov.tw/school/{$SchoolId}";
                $TadDataCenter->saveCustomData([$period => $lunch_error]);
            }
        }

        $safeId = preg_replace('/[^A-Za-z0-9_-]/', '', $SchoolId);
        $responsive_tabs = new EasyResponsiveTabs("#lunch3Tab_{$safeId}");
        $responsive_tabs->render();
        $kitchenTab = new EasyResponsiveTabs("#kitchenTab_{$safeId}");
        $kitchenTab->render();
    }

    $xoopsTpl->assign('lunch', $lunch);
}

function re_get($SchoolId, $period)
{
    global $xoopsModuleConfig;
    $schoolIdCfg = (string) ($xoopsModuleConfig['SchoolId'] ?? '');
    $SchoolIdArr = array_filter(array_map('trim', explode(';', $schoolIdCfg)), static fn($v) => '' !== $v);
    if (!in_array($SchoolId, $SchoolIdArr, true) || !validateDate($period)) {
        return;
    }
    //刪除資料：
    $TadDataCenter = new TadDataCenter('tad_lunch3');
    $TadDataCenter->set_col('SchoolId', $SchoolId);
    $TadDataCenter->delData($period);
}

function validateDate($date, $format = 'Y-m-d')
{
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) == $date;
}
