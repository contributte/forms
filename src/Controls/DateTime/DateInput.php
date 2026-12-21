<?php declare(strict_types = 1);

namespace Contributte\Forms\Controls\DateTime;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use Nette\Forms\Container;
use Nette\Utils\Html;

class DateInput extends AbstractDateTimeInput
{

	protected string $defaultHumanFormat = 'Y-m-d';

	protected string $htmlFormat = 'Y-m-d';

	protected string $htmlClass = 'date-input';

	public static function register(?string $defaultFormat = null): void
	{
		/** @param string|string[]|null $format */
		$callback = static fn (Container $container, string $name, ?string $label = null, string|array|null $format = null, ?DateTimeZone $inputTimezone = null): DateInput => $container[$name] = new DateInput($label, $format ?? $defaultFormat);

		Container::extensionMethod('addDate', $callback);
	}

	public function getControl(): Html
	{
		$control = parent::getControl();
		if (!$this->hasCustomFormat()) {
			$control->setAttribute('type', 'date');
		}

		return $control;
	}

	protected function normalizeDateTime(DateTimeInterface $datetime): DateTimeImmutable
	{
		$datetime = parent::normalizeDateTime($datetime);
		$datetime = $datetime->setTime(0, 0, 0, 0);

		return $datetime;
	}

}
