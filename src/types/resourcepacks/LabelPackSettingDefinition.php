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
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;

/**
 * Spec name: LabelSetting
 */
final class LabelPackSettingDefinition extends PackSettingDefinition{

	public function __construct(
		private string $text
	){}

	public function getTypeId() : int{
		return PackSettingDefinitionType::LABEL;
	}

	public function getText() : string{ return $this->text; }

	public static function readFields(ByteBufferReader $in) : self{
		$text = CommonTypes::getString($in);

		return new self($text);
	}

	protected function writeFields(ByteBufferWriter $out) : void{
		CommonTypes::putString($out, $this->text);
	}
}
