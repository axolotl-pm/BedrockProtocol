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
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\PacketDecodeException;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;

/**
 * @see RemotePackSettingsPack
 */
abstract class PackSettingDefinition{

	abstract public function getTypeId() : int;

	abstract protected function writeFields(ByteBufferWriter $out) : void;

	public static function read(ByteBufferReader $in) : self{
		$typeId = VarInt::readUnsignedInt($in);
		$typeName = CommonTypes::getString($in);
		$expectedTypeName = PackSettingDefinitionType::name($typeId);
		if($typeName !== $expectedTypeName){
			throw new PacketDecodeException("Pack setting type \"$typeName\" does not match variant $typeId (\"$expectedTypeName\")");
		}
		return match($typeId){
			PackSettingDefinitionType::LABEL => LabelPackSettingDefinition::readFields($in),
			PackSettingDefinitionType::SLIDER => SliderPackSettingDefinition::readFields($in),
			PackSettingDefinitionType::TOGGLE => TogglePackSettingDefinition::readFields($in),
			PackSettingDefinitionType::DROPDOWN => DropdownPackSettingDefinition::readFields($in),
			PackSettingDefinitionType::MULTI_SELECT => MultiSelectPackSettingDefinition::readFields($in),
			default => throw new PacketDecodeException("Unknown pack setting type $typeId"),
		};
	}

	public function write(ByteBufferWriter $out) : void{
		VarInt::writeUnsignedInt($out, $this->getTypeId());
		CommonTypes::putString($out, PackSettingDefinitionType::name($this->getTypeId()));
		$this->writeFields($out);
	}
}
