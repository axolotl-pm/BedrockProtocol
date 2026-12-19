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
 * Spec name: DropdownSetting
 */
final class DropdownPackSettingDefinition extends PackSettingDefinition{

	/**
	 * @param PackSettingDropdownOption[] $options
	 * @phpstan-param list<PackSettingDropdownOption> $options
	 */
	public function __construct(
		private string $name,
		private string $text,
		private array $options,
		private string $default
	){}

	public function getTypeId() : int{
		return PackSettingDefinitionType::DROPDOWN;
	}

	public function getName() : string{ return $this->name; }

	public function getText() : string{ return $this->text; }

	/**
	 * @return PackSettingDropdownOption[]
	 * @phpstan-return list<PackSettingDropdownOption>
	 */
	public function getOptions() : array{ return $this->options; }

	public function getDefault() : string{ return $this->default; }

	public static function readFields(ByteBufferReader $in) : self{
		$name = CommonTypes::getString($in);
		$text = CommonTypes::getString($in);
		$options = CommonTypes::readList($in, PackSettingDropdownOption::read(...), ListSizeLimits::DROPDOWN_SETTING_OPTIONS);
		$default = CommonTypes::getString($in);

		return new self($name, $text, $options, $default);
	}

	protected function writeFields(ByteBufferWriter $out) : void{
		CommonTypes::putString($out, $this->name);
		CommonTypes::putString($out, $this->text);
		CommonTypes::writeList($out, $this->options, static fn(ByteBufferWriter $out, PackSettingDropdownOption $option) => $option->write($out));
		CommonTypes::putString($out, $this->default);
	}
}
