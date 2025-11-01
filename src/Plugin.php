<?php
/**
 * @package   Daan/ModifyLicenseCheck
 * @author    Daan van den Bergh
 *            https://daan.dev
 * @license   MIT
 * @copyright 2025 (c) All Rights Reserved.
 */

namespace Daan\ModifyLicenseCheck;

class Plugin {
	/**
	 * Build class.
	 */
	public function __construct() {
		$this->init();
	}

	/**
	 * Filter & Action hooks.
	 *
	 * @return void
	 */
	private function init() {
		add_filter( 'edd_remote_license_check_response', [ $this, 'maybe_modify_response' ], 10, 3 );
	}

	/**
	 * Modify the response of the license check if all conditions are met.
	 *
	 * @filter edd_remote_license_check_response
	 *
	 * @param $response
	 * @param $args
	 * @param $license_id
	 *
	 * @return mixed
	 */
	public function maybe_modify_response( $response, $args, $license_id ) {
		// Check if EDD Recurring is active.
		if ( ! function_exists( 'EDD_Recurring' ) ) {
			return $response;
		}

		// Get license by ID
		$license = edd_software_licensing()->get_license( $license_id );

		// No need to continue if we can't find the license.
		if ( empty( $license ) ) {
			return $response;
		}

		// Although not clearly stated, the payment ID is the parent payment ID.
		$parent_payment_id = $license->__get( 'payment_id' );
		$is_sub            = edd_get_payment_meta( $parent_payment_id, '_edd_subscription_payment' );

		if ( empty( $is_sub ) ) {
			$response[ 'subscription_status' ] = 'none';

			return $response;
		}

		$subs_db = new \EDD_Subscriptions_DB();
		$sub     = $subs_db->get_subscriptions( [ 'parent_payment_id' => $parent_payment_id ] );

		if ( count( $sub ) !== 1 ) {
			return $response;
		}

		$sub = $sub[ 0 ];

		if ( empty( $sub->status ) && empty( $sub->id ) ) {
			return $response;
		}

		$response[ 'subscription_status' ] = $sub->status; // expired/cancelled/active
		$response[ 'subscription_id' ]     = $sub->id;

		return $response;
	}
}
