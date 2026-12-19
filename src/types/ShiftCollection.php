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

namespace pocketmine\network\mcpe\protocol\types;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;

/**
 * Spec name: ShiftCollection
 */
final class ShiftCollection{

	/**
	 * @param string[] $steps
	 * @phpstan-param list<string> $steps
	 */
	public function __construct(
		private string $collectionName,
		private array $steps
	){}

	public function getCollectionName() : string{ return $this->collectionName; }

	/**
	 * @return string[]
	 * @phpstan-return list<string>
	 */
	public function getSteps() : array{ return $this->steps; }

	public static function read(ByteBufferReader $in) : self{
		$collectionName = CommonTypes::getString($in);
		$steps = CommonTypes::readList($in, CommonTypes::getString(...));

		return new self($collectionName, $steps);
	}

	public function write(ByteBufferWriter $out) : void{
		CommonTypes::putString($out, $this->collectionName);
		CommonTypes::writeList($out, $this->steps, CommonTypes::putString(...));
	}
}
