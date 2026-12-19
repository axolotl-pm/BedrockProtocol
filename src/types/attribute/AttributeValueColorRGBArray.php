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

namespace pocketmine\network\mcpe\protocol\types\attribute;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;
use pocketmine\color\Color;
use pocketmine\network\mcpe\protocol\PacketDecodeException;

/**
 * Spec name: Color255RGB (array form)
 * @see AttributeValueLighting
 * @see AttributeValueAtmosphere
 */
final class AttributeValueColorRGBArray extends AttributeValueColorValue{
	public const ID = AttributeValueColorType::ARRAY;

	public function __construct(
		private Color $value
	){}

	public function getTypeId() : int{
		return self::ID;
	}

	public function getValue() : Color{ return $this->value; }

	public static function read(ByteBufferReader $in) : self{
		$r = LE::readUnsignedInt($in);
		$g = LE::readUnsignedInt($in);
		$b = LE::readUnsignedInt($in);

		return new self(
			new Color($r, $g, $b)
		);
	}

	public function write(ByteBufferWriter $out) : void{
		LE::writeUnsignedInt($out, $this->value->getR());
		LE::writeUnsignedInt($out, $this->value->getG());
		LE::writeUnsignedInt($out, $this->value->getB());
	}

	public static function readRGB(ByteBufferReader $in) : AttributeValueColorValue{
		return match(VarInt::readUnsignedInt($in)){
			self::ID => self::read($in),
			AttributeValueColorString::ID => AttributeValueColorString::read($in),
			default => throw new PacketDecodeException("Unknown Color255RGB type"),
		};
	}

	public static function writeRGB(ByteBufferWriter $out, AttributeValueColorValue $value) : void{
		VarInt::writeUnsignedInt($out, $value->getTypeId());
		$value->write($out);
	}
}
