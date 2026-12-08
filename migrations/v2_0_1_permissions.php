<?php

namespace wolfsblvt\onlinetime\migrations;

/** Adds the profile-view permission and grants it to registered members. */
class v2_0_1_permissions extends \phpbb\db\migration\migration
{
	/** @return array */
	public static function depends_on()
	{
		return array('\wolfsblvt\onlinetime\migrations\v2_0_0_schema');
	}

	/** @return array */
	public function update_data()
	{
		return array(
			array('permission.add', array('u_onlinetime_view')),
			array('permission.permission_set', array('ROLE_USER_FULL', 'u_onlinetime_view')),
			array('permission.permission_set', array('ROLE_USER_STANDARD', 'u_onlinetime_view')),
			array('permission.permission_set', array('REGISTERED', 'u_onlinetime_view', 'group')),
			array('permission.permission_set', array('REGISTERED_COPPA', 'u_onlinetime_view', 'group')),
		);
	}

	/** @return array */
	public function revert_data()
	{
		return array(
			array('permission.permission_unset', array('ROLE_USER_FULL', 'u_onlinetime_view')),
			array('permission.permission_unset', array('ROLE_USER_STANDARD', 'u_onlinetime_view')),
			array('permission.permission_unset', array('REGISTERED', 'u_onlinetime_view', 'group')),
			array('permission.permission_unset', array('REGISTERED_COPPA', 'u_onlinetime_view', 'group')),
			array('permission.remove', array('u_onlinetime_view')),
		);
	}
}
