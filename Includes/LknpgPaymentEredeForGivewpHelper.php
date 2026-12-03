<?php

namespace Lknpg\PaymentEredeForGivewp\Includes;
// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use Give\Log\LogFactory;
use Datetime;

/**
 * Helper plugin class
 *
 * This is used to define functions that are called
 * in general by this plugin
 *
 * @since      1.0.0
 * @package    Payment_Erede_For_Givewp_Helper
 * @subpackage Payment_Erede_For_Givewp_Helper/includes
 * @author     Link Nacional <contato@linknacional.com>
 */
abstract class LknpgPaymentEredeForGivewpHelper {
    /**
     * Get all paymethod config options
     *
     * @since 1.0.0
     *
     * @param  string $type 
     *
     * @return array
     */
    public static function get_configs($type) :array {
        $configs = array();
        switch ($type) {
            case 'credit':
                $configs['env'] = give_get_option('lkn_erede_credit_env_setting_field', 'sandbox');
                $configs['pv'] = give_get_option('lkn_erede_credit_pv_setting_field', '');
                $configs['token'] = give_get_option('lkn_erede_credit_token_setting_field', '');
                $configs['billing_fields'] = give_get_option('lkn_erede_credit_billing_fields_setting_field', 'disabled');
                $configs['debug'] = give_get_option('lkn_erede_credit_debug_setting_field', 'disabled');
                $description = give_get_option('lkn_erede_credit_softdescription_setting_field', 'Doação');
                $configs['description'] = LknpgPaymentEredeForGivewpHelper::format_softdescriptor_string($description);
                $configs['withoutAuth3DS'] = give_get_option('lkn_erede_credit_transaction_without_authentication');
                $configs['withoutDescription'] = give_get_option('lkn_erede_credit_enable_transaction_without_description');

                if ('production' === $configs['env']) {
                    $configs['api_url'] = 'https://api.userede.com.br/erede/v2/transactions';
                    $configs['api_token_url'] = 'https://api.userede.com.br/redelabs/oauth2/token';
                } else {
                    $configs['api_url'] = 'https://sandbox-erede.useredecloud.com.br/v2/transactions';
                    $configs['api_token_url'] = 'https://rl7-sandbox-api.useredecloud.com.br/oauth2/token';
                }

                break;
            case 'debit-3ds':
                $configs['env'] = give_get_option('lkn_erede_debit_3ds_env_setting_field', 'sandbox');
                $configs['pv'] = give_get_option('lkn_erede_debit_3ds_pv_setting_field', '');
                $configs['token'] = give_get_option('lkn_erede_debit_3ds_token_setting_field', '');
                $configs['billing_fields'] = give_get_option('lkn_erede_debit_3ds_billing_fields_setting_field', 'disabled');
                $configs['debug'] = give_get_option('lkn_erede_debit_3ds_debug_setting_field', 'disabled');
                $description = give_get_option('lkn_erede_debit_3ds_softdescription_setting_field', 'Doação');
                $configs['description'] = LknpgPaymentEredeForGivewpHelper::format_softdescriptor_string($description);
                $configs['withoutDescription'] = give_get_option('lkn_erede_debit_3ds_enable_transaction_without_description');

                if ('production' === $configs['env']) {
                    $configs['api_url'] = 'https://api.userede.com.br/erede/v2/transactions';
                    $configs['api_token_url'] = 'https://api.userede.com.br/redelabs/oauth2/token';
                } else {
                    $configs['api_url'] = 'https://sandbox-erede.useredecloud.com.br/v2/transactions';
                    $configs['api_token_url'] = 'https://rl7-sandbox-api.useredecloud.com.br/oauth2/token';
                }

                break;
            
            default:
                # code...
                break;
        }

        return $configs;
    }

    public static function regLog($logType, $category, $description, $data, $forceLog = false): void {
        if (give_get_option('lkn_getnet_debug') == 'enabled' || $forceLog) {
            $logFactory = new LogFactory();
            $log = $logFactory->make(
                $logType,
                $description,
                $category,
                'Payment E-REDE for GiveWP',
                $data
            );
            $log->save();
        }
    }

    /**
     * Monta a URL de destino depois de um pagamento aprovado.
     *
     * Desde o Give 3.0 a página de recibo oficial é servida pela rota
     * `donation-confirmation-receipt-view`, identificada pela purchase key da
     * doação. A página antiga (`?donation_id=`) ainda é usada como fallback
     * quando a doação não tem purchase key, para nunca deixar o doador sem
     * destino após o 3DS.
     *
     * @since 1.0.0
     *
     * @param int $donation_id
     *
     * @return string
     */
    public static function get_receipt_redirect_url(int $donation_id): string {
        $purchase_key = give_get_payment_meta($donation_id, '_give_payment_purchase_key', true);

        if (empty($purchase_key)) {
            return give_get_success_page_uri() . '?donation_id=' . $donation_id;
        }

        return add_query_arg(
            array(
                'givewp-route' => 'donation-confirmation-receipt-view',
                'receipt-id' => $purchase_key,
            ),
            home_url('/')
        );
    }

    public static function format_softdescriptor_string($str) :string {
        $str = preg_replace('/[áàãâä]/ui', 'a', $str);
        $str = preg_replace('/[éèêë]/ui', 'e', $str);
        $str = preg_replace('/[íìîï]/ui', 'i', $str);
        $str = preg_replace('/[óòõôö]/ui', 'o', $str);
        $str = preg_replace('/[úùûü]/ui', 'u', $str);
        $str = preg_replace('/[ç]/ui', 'c', $str);
        $str = preg_replace('/[^a-zA-Z0-9_]/', '', $str);

        return $str;
    }
}
