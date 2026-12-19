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
use pmmp\encoding\LE;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;

/**
 * Spec name: SliderSetting
 */
final class SliderPackSettingDefinition extends PackSettingDefinition{

	public function __construct(
		private string $name,
		private string $text,
		private float $min,
		private float $max,
		private float $step,
		private float $default
	){}

	public function getTypeId() : int{
		return PackSettingDefinitionType::SLIDER;
	}

	public function getName() : string{ return $this->name; }

	public function getText() : string{ return $this->text; }

	public function getMin() : float{ return $this->min; }

	public function getMax() : float{ return $this->max; }

	public function getStep() : float{ return $this->step; }

	public function getDefault() : float{ return $this->default; }

	public static function readFields(ByteBufferReader $in) : self{
		$name = CommonTypes::getString($in);
		$text = CommonTypes::getString($in);
		$min = LE::readFloat($in);
		$max = LE::readFloat($in);
		$step = LE::readFloat($in);
		$default = LE::readFloat($in);

		return new self($name, $text, $min, $max, $step, $default);
	}

	protected function writeFields(ByteBufferWriter $out) : void{
		CommonTypes::putString($out, $this->name);
		CommonTypes::putString($out, $this->text);
		LE::writeFloat($out, $this->min);
		LE::writeFloat($out, $this->max);
		LE::writeFloat($out, $this->step);
		LE::writeFloat($out, $this->default);
	}
}
