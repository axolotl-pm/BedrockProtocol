<?php

/*
 * This file is part of BedrockProtocol.
 * Copyright (C) 2014-2022 PocketMine Team <https://github.com/pmmp/BedrockProtocol>
 *
 * BedrockProtocol is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 */

declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol\types\resourcepacks;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pocketmine\network\mcpe\protocol\ListSizeLimits;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;

/**
 * Spec name: MultiSelectSetting
 */
final class MultiSelectPackSettingDefinition extends PackSettingDefinition{

	/**
	 * @param PackSettingDropdownOption[] $options
	 * @param string[]                    $defaults
	 * @phpstan-param list<PackSettingDropdownOption> $options
	 * @phpstan-param list<string>                    $defaults
	 */
	public function __construct(
		private string $name,
		private string $text,
		private array $options,
		private array $defaults,
		private string $selectionText
	){}

	public function getTypeId() : int{
		return PackSettingDefinitionType::MULTI_SELECT;
	}

	public function getName() : string{ return $this->name; }

	public function getText() : string{ return $this->text; }

	/**
	 * @return PackSettingDropdownOption[]
	 * @phpstan-return list<PackSettingDropdownOption>
	 */
	public function getOptions() : array{ return $this->options; }

	/**
	 * @return string[]
	 * @phpstan-return list<string>
	 */
	public function getDefaults() : array{ return $this->defaults; }

	public function getSelectionText() : string{ return $this->selectionText; }

	public static function readFields(ByteBufferReader $in) : self{
		$name = CommonTypes::getString($in);
		$text = CommonTypes::getString($in);
		$options = CommonTypes::readList($in, PackSettingDropdownOption::read(...), ListSizeLimits::MULTI_SELECT_SETTING_OPTIONS);
		$defaults = CommonTypes::readList($in, CommonTypes::getString(...), ListSizeLimits::MULTI_SELECT_SETTING_DEFAULTS);
		$selectionText = CommonTypes::getString($in);

		return new self($name, $text, $options, $defaults, $selectionText);
	}

	protected function writeFields(ByteBufferWriter $out) : void{
		CommonTypes::putString($out, $this->name);
		CommonTypes::putString($out, $this->text);
		CommonTypes::writeList($out, $this->options, static fn(ByteBufferWriter $out, PackSettingDropdownOption $option) => $option->write($out));
		CommonTypes::writeList($out, $this->defaults, CommonTypes::putString(...));
		CommonTypes::putString($out, $this->selectionText);
	}
}
