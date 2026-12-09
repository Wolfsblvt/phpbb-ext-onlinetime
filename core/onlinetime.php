<?php

namespace wolfsblvt\onlinetime\core;

/** Records signed-in activity and reads per-member statistics. */
class onlinetime
{
	/** @var \phpbb\db\driver\driver_interface */
	protected $db;

	/** @var \phpbb\config\config */
	protected $config;

	/** @var \phpbb\user */
	protected $user;

	/** @var \wolfsblvt\onlinetime\core\formatter */
	protected $formatter;

	/** @var string */
	protected $onlineTimeTable;

	/** @var string */
	protected $onlineTimeDaysTable;

	/**
	 * @param \phpbb\db\driver\driver_interface $db
	 * @param \phpbb\config\config $config
	 * @param \phpbb\user $user
	 * @param formatter $formatter
	 * @param string $onlineTimeTable
	 * @param string $onlineTimeDaysTable
	 */
	public function __construct(
		\phpbb\db\driver\driver_interface $db,
		\phpbb\config\config $config,
		\phpbb\user $user,
		formatter $formatter,
		$onlineTimeTable,
		$onlineTimeDaysTable
	) {
		$this->db = $db;
		$this->config = $config;
		$this->user = $user;
		$this->formatter = $formatter;
		$this->onlineTimeTable = $onlineTimeTable;
		$this->onlineTimeDaysTable = $onlineTimeDaysTable;
	}

	/**
	 * Adds elapsed time for the signed-in user when their previous request is recent.
	 *
	 * Simultaneous requests from one member are expected (several tabs, prefetching). Each interval is
	 * claimed with a compare-and-set on the last action, so only one request adds it.
	 *
	 * @return void
	 */
	public function track_current_user()
	{
		// phpBB sets is_registered only for signed-in normal and founder accounts: guests and bots are skipped.
		if (empty($this->user->data['is_registered']))
		{
			return;
		}

		$userId = (int) $this->user->data['user_id'];
		$now = time();
		$sql = 'SELECT user_last_action, user_total_time
			FROM ' . $this->onlineTimeTable . '
			WHERE user_id = ' . $userId;
		$result = $this->db->sql_query($sql);
		$row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		if (!$row)
		{
			$this->insert_online_time($userId, $now);
			return;
		}

		$lastAction = (int) $row['user_last_action'];
		if ($now <= $lastAction)
		{
			return;
		}

		$onlineWindow = max(0, (int) $this->config['load_online_time']) * 60;
		$elapsed = ($lastAction > $now - $onlineWindow) ? $now - $lastAction : 0;
		$sql = 'UPDATE ' . $this->onlineTimeTable . '
			SET user_last_action = ' . $now . ',
				user_total_time = user_total_time + ' . $elapsed . '
			WHERE user_id = ' . $userId . '
				AND user_last_action = ' . $lastAction;
		$this->db->sql_query($sql);

		if ((int) $this->db->sql_affectedrows() < 1)
		{
			// Another request of the same member has already claimed this interval.
			return;
		}

		if ($elapsed > 0)
		{
			$this->add_elapsed_time_to_days($userId, $lastAction, $now);
		}
	}

	/**
	 * Reads total and average daily time for one member.
	 *
	 * @param int $userId Member whose profile is being viewed.
	 * @return array{total: int, average: int}
	 */
	public function get_member_statistics($userId)
	{
		$userId = (int) $userId;
		$sql = 'SELECT user_total_time
			FROM ' . $this->onlineTimeTable . '
			WHERE user_id = ' . $userId;
		$result = $this->db->sql_query($sql);
		$total = (int) $this->db->sql_fetchfield('user_total_time');
		$this->db->sql_freeresult($result);

		$sql = 'SELECT AVG(day_total_time) AS average_time
			FROM ' . $this->onlineTimeDaysTable . '
			WHERE user_id = ' . $userId;
		$result = $this->db->sql_query($sql);
		$average = (int) $this->db->sql_fetchfield('average_time');
		$this->db->sql_freeresult($result);

		return array(
			'total' => $total,
			'average' => $average,
		);
	}

	/**
	 * Formats a stored duration for the current user's language.
	 *
	 * @param int $seconds Duration in seconds.
	 * @return string
	 */
	public function format_duration($seconds)
	{
		return $this->formatter->format($seconds);
	}

	/**
	 * Removes all recorded time of deleted members.
	 *
	 * @param int[] $userIds
	 * @return void
	 */
	public function delete_members($userIds)
	{
		$userIds = array_map('intval', $userIds);
		if (empty($userIds))
		{
			return;
		}

		foreach (array($this->onlineTimeTable, $this->onlineTimeDaysTable) as $table)
		{
			$sql = 'DELETE FROM ' . $table . '
				WHERE ' . $this->db->sql_in_set('user_id', $userIds);
			$this->db->sql_query($sql);
		}
	}

	protected function insert_online_time($userId, $now)
	{
		$sql = 'INSERT INTO ' . $this->onlineTimeTable . ' ' . $this->db->sql_build_array('INSERT', array(
			'user_id' => (int) $userId,
			'user_last_action' => (int) $now,
			'user_total_time' => 0,
		));
		// A simultaneous first request may have inserted the row already; its zero start is the same.
		$this->try_query($sql);
	}

	/**
	 * Runs a statement that may lose a race against the same insert, without showing an SQL error page.
	 *
	 * @param string $sql
	 * @return bool Whether the statement succeeded.
	 */
	protected function try_query($sql)
	{
		$this->db->sql_return_on_error(true);
		$succeeded = (bool) $this->db->sql_query($sql);
		$this->db->sql_return_on_error(false);

		return $succeeded;
	}

	protected function add_elapsed_time_to_days($userId, $start, $end)
	{
		$cursor = (int) $start;
		while ($cursor < $end)
		{
			$day = strtotime('today', $cursor);
			$nextDay = strtotime('+1 day', $day);
			$segmentEnd = min($end, $nextDay);
			$seconds = $segmentEnd - $cursor;
			$this->add_time_to_day($userId, $day, $seconds);
			$cursor = $segmentEnd;
		}
	}

	protected function add_time_to_day($userId, $day, $seconds)
	{
		$update = 'UPDATE ' . $this->onlineTimeDaysTable . '
			SET day_total_time = day_total_time + ' . (int) $seconds . '
			WHERE user_id = ' . (int) $userId . '
				AND day = ' . (int) $day;
		$this->db->sql_query($update);

		if ($this->db->sql_affectedrows() > 0)
		{
			return;
		}

		$insert = 'INSERT INTO ' . $this->onlineTimeDaysTable . ' ' . $this->db->sql_build_array('INSERT', array(
			'user_id' => (int) $userId,
			'day' => (int) $day,
			'day_total_time' => (int) $seconds,
		));
		if (!$this->try_query($insert))
		{
			// Another request created the day row in between; add to it instead.
			$this->db->sql_query($update);
		}
	}
}
