<?php

namespace wolfsblvt\onlinetime\event;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/** Connects phpBB events to online-time tracking, profile display, and preferences. */
class listener implements EventSubscriberInterface
{
	/** @var \wolfsblvt\onlinetime\core\onlinetime */
	protected $onlinetime;

	/** @var \phpbb\auth\auth */
	protected $auth;

	/** @var \phpbb\template\template */
	protected $template;

	/** @var \phpbb\user */
	protected $user;

	/** @var \phpbb\request\request */
	protected $request;

	/**
	 * @param \wolfsblvt\onlinetime\core\onlinetime $onlinetime
	 * @param \phpbb\auth\auth $auth
	 * @param \phpbb\template\template $template
	 * @param \phpbb\user $user
	 * @param \phpbb\request\request $request
	 */
	public function __construct(
		\wolfsblvt\onlinetime\core\onlinetime $onlinetime,
		\phpbb\auth\auth $auth,
		\phpbb\template\template $template,
		\phpbb\user $user,
		\phpbb\request\request $request
	) {
		$this->onlinetime = $onlinetime;
		$this->auth = $auth;
		$this->template = $template;
		$this->user = $user;
		$this->request = $request;
	}

	/** @return array<string, string> */
	public static function getSubscribedEvents()
	{
		return array(
			'core.user_setup' => 'track_user',
			'core.memberlist_view_profile' => 'show_member_profile',
			'core.permissions' => 'add_permissions',
			'core.ucp_prefs_personal_data' => 'load_user_preferences',
			'core.ucp_prefs_personal_update_data' => 'save_user_preferences',
			'core.delete_user_after' => 'delete_member_data',
		);
	}

	/** @param \phpbb\event\data $event */
	public function track_user($event)
	{
		$this->onlinetime->track_current_user();
	}

	/** @param \phpbb\event\data $event */
	public function delete_member_data($event)
	{
		$this->onlinetime->delete_members($event['user_ids']);
	}

	/** @param \phpbb\event\data $event */
	public function show_member_profile($event)
	{
		$this->user->add_lang_ext('wolfsblvt/onlinetime', 'onlinetime');

		$member = $event['member'];
		$memberId = (int) $member['user_id'];
		$currentUserId = (int) $this->user->data['user_id'];
		// The member's own setting, not their current session: someone who is merely offline is not hiding.
		$isInvisible = empty($member['user_allow_viewonline']);
		$isHidden = !empty($member['wolfsblvt_onlinetime_hide']);
		$canSeeHiddenUsers = $this->auth->acl_get('u_viewonline');

		$canView = $this->auth->acl_get('u_onlinetime_view')
			&& (!$isInvisible || $memberId === $currentUserId || $canSeeHiddenUsers)
			&& (!$isHidden || $memberId === $currentUserId || $canSeeHiddenUsers);

		if (!$canView)
		{
			$this->template->assign_vars(array(
				'ONLINETIME_CAN_SEE' => false,
			));

			return;
		}

		$this->user->add_lang_ext('wolfsblvt/onlinetime', 'formatter');
		$statistics = $this->onlinetime->get_member_statistics($memberId);

		$this->template->assign_vars(array(
			'ONLINETIME_CAN_SEE' => true,
			'ONLINETIME_TOTAL' => $this->onlinetime->format_duration($statistics['total']),
			'ONLINETIME_AVERAGE' => $this->user->lang(
				'ONLINETIME_AVERAGE',
				$this->onlinetime->format_duration($statistics['average'])
			),
		));
	}

	/** @param \phpbb\event\data $event */
	public function add_permissions($event)
	{
		$permissions = $event['permissions'];
		$permissions['u_onlinetime_view'] = array(
			'lang' => 'ACL_U_ONLINETIME_VIEW',
			'cat' => 'misc',
		);
		$event['permissions'] = $permissions;
	}

	/** @param \phpbb\event\data $event */
	public function load_user_preferences($event)
	{
		if (!$this->auth->acl_get('u_hideonline'))
		{
			return;
		}

		$defaultHideOnlineTime = $event['submit']
			? 0
			: (int) $this->user->data['wolfsblvt_onlinetime_hide'];
		$hideOnlineTime = $this->request->variable(
			'wolfsblvt_onlinetime_hide',
			$defaultHideOnlineTime
		);
		// phpBB filters event data back to its original top-level keys; update nested arrays through its event API.
		$event->update_subarray('data', 'wolfsblvt_onlinetime_hide', $hideOnlineTime);

		if (!$event['submit'])
		{
			$this->user->add_lang_ext('wolfsblvt/onlinetime', 'onlinetime');
			$this->template->assign_vars(array(
				'S_ONLINETIME_CAN_HIDE' => true,
				'S_ONLINETIME_USER_HIDE' => (bool) $hideOnlineTime,
			));
		}
	}

	/** @param \phpbb\event\data $event */
	public function save_user_preferences($event)
	{
		if (!$this->auth->acl_get('u_hideonline'))
		{
			return;
		}

		$data = $event['data'];
		$event->update_subarray(
			'sql_ary',
			'wolfsblvt_onlinetime_hide',
			(int) $data['wolfsblvt_onlinetime_hide']
		);
	}
}
