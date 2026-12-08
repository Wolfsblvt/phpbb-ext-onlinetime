<?php

namespace wolfsblvt\onlinetime\core;

/** Formats durations using the current user's language. */
class formatter
{
	/** @var \phpbb\user */
	protected $user;

	/** @param \phpbb\user $user */
	public function __construct(\phpbb\user $user)
	{
		$this->user = $user;
	}

	/**
	 * Formats a duration as non-zero day, hour, minute and second units.
	 *
	 * @param int $seconds Duration in seconds.
	 * @return string
	 */
	public function format($seconds)
	{
		$remaining = max(0, (int) $seconds);
		$units = array(
			'day' => 86400,
			'hour' => 3600,
			'minute' => 60,
			'second' => 1,
		);
		$parts = array();

		foreach ($units as $unit => $unitSeconds)
		{
			$count = intdiv($remaining, $unitSeconds);
			if ($count > 0 || ($unit === 'second' && !$parts))
			{
				$parts[] = $this->user->lang(
					'ONLINETIME_' . strtoupper($unit) . (($count === 1) ? '' : 'S'),
					$count
				);
				$remaining %= $unitSeconds;
			}
		}

		return implode(' ', $parts);
	}
}
