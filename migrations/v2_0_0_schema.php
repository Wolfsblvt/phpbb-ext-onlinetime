<?php

namespace wolfsblvt\onlinetime\migrations;

/** Creates the compatible online-time tables and profile preference column. */
class v2_0_0_schema extends \phpbb\db\migration\migration
{
	/** @return bool */
	public function effectively_installed()
	{
		return $this->db_tools->sql_table_exists($this->table_prefix . 'online_time')
			&& $this->db_tools->sql_table_exists($this->table_prefix . 'online_time_days')
			&& $this->db_tools->sql_column_exists(
				$this->table_prefix . 'users',
				'wolfsblvt_onlinetime_hide'
			);
	}

	/** @return array */
	public function update_schema()
	{
		$schema = array();
		$onlineTimeTable = $this->table_prefix . 'online_time';
		$onlineTimeDaysTable = $this->table_prefix . 'online_time_days';
		$usersTable = $this->table_prefix . 'users';

		// Keep the migration's step list stable: phpBB resumes schema work by step index.
		$schema['add_tables'][$onlineTimeTable] = array(
			'COLUMNS' => array(
				'user_id' => array('UINT:8', 0),
				'user_last_action' => array('UINT:11', 0),
				'user_total_time' => array('UINT:11', 0),
			),
			'PRIMARY_KEY' => 'user_id',
		);
		$schema['add_tables'][$onlineTimeDaysTable] = array(
			'COLUMNS' => array(
				'user_id' => array('UINT:8', 0),
				'day' => array('UINT:11', 0),
				'day_total_time' => array('UINT:11', 0),
			),
			'PRIMARY_KEY' => array('user_id', 'day'),
		);

		if (!$this->db_tools->sql_column_exists($usersTable, 'wolfsblvt_onlinetime_hide'))
		{
			$schema['add_columns'][$usersTable] = array(
				'wolfsblvt_onlinetime_hide' => array('BOOL', 0),
			);
		}

		return $schema;
	}

	/** @return array */
	public function revert_schema()
	{
		$schema = array(
			'drop_tables' => array(),
			'drop_columns' => array(),
		);
		$onlineTimeTable = $this->table_prefix . 'online_time';
		$onlineTimeDaysTable = $this->table_prefix . 'online_time_days';
		$usersTable = $this->table_prefix . 'users';

		if ($this->db_tools->sql_table_exists($onlineTimeTable))
		{
			$schema['drop_tables'][] = $onlineTimeTable;
		}
		if ($this->db_tools->sql_table_exists($onlineTimeDaysTable))
		{
			$schema['drop_tables'][] = $onlineTimeDaysTable;
		}
		if ($this->db_tools->sql_column_exists($usersTable, 'wolfsblvt_onlinetime_hide'))
		{
			$schema['drop_columns'][$usersTable] = array('wolfsblvt_onlinetime_hide');
		}

		return $schema;
	}
}
