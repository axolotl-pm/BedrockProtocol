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
use pocketmine\network\mcpe\protocol\types\BoolPackSetting;
use pocketmine\network\mcpe\protocol\types\FloatPackSetting;
use pocketmine\network\mcpe\protocol\types\PackSetting;
use pocketmine\network\mcpe\protocol\types\PackSettingType;
use pocketmine\network\mcpe\protocol\types\StringArrayPackSetting;
use pocketmine\network\mcpe\protocol\types\StringPackSetting;
use Ramsey\Uuid\UuidInterface;
use function count;

/**
 * Spec name: RemotePackSettingsPack
 */
final class RemotePackSettingsPack{

	/**
	 * @param PackSettingDefinition[]          $settingsDefinitions
	 * @param PackSetting[]                    $settingsValues
	 * @param RemotePackSettingsLocalization[] $localizationKeys
	 * @phpstan-param list<PackSettingDefinition>          $settingsDefinitions
	 * @phpstan-param array<string, PackSetting>           $settingsValues
	 * @phpstan-param list<RemotePackSettingsLocalization> $localizationKeys
	 */
	public function __construct(
		private UuidInterface $packId,
		private string $packVersion,
		private string $contentId,
		private string $name,
		private string $description,
		private bool $isMarketplaceItem,
		private bool $isPlatformLocked,
		private bool $isAddon,
		private array $settingsDefinitions,
		private array $settingsValues,
		private array $localizationKeys
	){}

	public function getPackId() : UuidInterface{ return $this->packId; }

	public function getPackVersion() : string{ return $this->packVersion; }

	public function getContentId() : string{ return $this->contentId; }

	public function getName() : string{ return $this->name; }

	public function getDescription() : string{ return $this->description; }

	public function isMarketplaceItem() : bool{ return $this->isMarketplaceItem; }

	public function isPlatformLocked() : bool{ return $this->isPlatformLocked; }

	public function isAddon() : bool{ return $this->isAddon; }

	/**
	 * @return PackSettingDefinition[]
	 * @phpstan-return list<PackSettingDefinition>
	 */
	public function getSettingsDefinitions() : array{ return $this->settingsDefinitions; }

	/**
	 * @return PackSetting[]
	 * @phpstan-return array<string, PackSetting>
	 */
	public function getSettingsValues() : array{ return $this->settingsValues; }

	/**
	 * @return RemotePackSettingsLocalization[]
	 * @phpstan-return list<RemotePackSettingsLocalization>
	 */
	public function getLocalizationKeys() : array{ return $this->localizationKeys; }

	public static function read(ByteBufferReader $in) : self{
		$packId = CommonTypes::getUUID($in);
		$packVersion = CommonTypes::getString($in);
		$contentId = CommonTypes::getString($in);
		$name = CommonTypes::getString($in);
		$description = CommonTypes::getString($in);
		$isMarketplaceItem = CommonTypes::getBool($in);
		$isPlatformLocked = CommonTypes::getBool($in);
		$isAddon = CommonTypes::getBool($in);
		$settingsDefinitions = CommonTypes::readList($in, PackSettingDefinition::read(...));

		$settingsValues = [];
		foreach(CommonTypes::readList($in, self::readSettingValue(...)) as $setting){
			$settingName = $setting->getName();
			if(isset($settingsValues[$settingName])){
				throw new PacketDecodeException("Repeated pack setting value for \"$settingName\"");
			}
			$settingsValues[$settingName] = $setting;
		}

		$localizationKeys = CommonTypes::readList($in, RemotePackSettingsLocalization::read(...));

		return new self(
			$packId,
			$packVersion,
			$contentId,
			$name,
			$description,
			$isMarketplaceItem,
			$isPlatformLocked,
			$isAddon,
			$settingsDefinitions,
			$settingsValues,
			$localizationKeys
		);
	}

	private static function readSettingValue(ByteBufferReader $in) : PackSetting{
		$settingName = CommonTypes::getString($in);
		return match(PackSettingType::fromPacket(VarInt::readUnsignedInt($in))){
			PackSettingType::FLOAT => FloatPackSetting::read($in, $settingName),
			PackSettingType::BOOL => BoolPackSetting::read($in, $settingName),
			PackSettingType::STRING => StringPackSetting::read($in, $settingName),
			PackSettingType::STRING_ARRAY => StringArrayPackSetting::read($in, $settingName),
		};
	}

	public function write(ByteBufferWriter $out) : void{
		CommonTypes::putUUID($out, $this->packId);
		CommonTypes::putString($out, $this->packVersion);
		CommonTypes::putString($out, $this->contentId);
		CommonTypes::putString($out, $this->name);
		CommonTypes::putString($out, $this->description);
		CommonTypes::putBool($out, $this->isMarketplaceItem);
		CommonTypes::putBool($out, $this->isPlatformLocked);
		CommonTypes::putBool($out, $this->isAddon);
		CommonTypes::writeList($out, $this->settingsDefinitions, static fn(ByteBufferWriter $out, PackSettingDefinition $definition) => $definition->write($out));

		VarInt::writeUnsignedInt($out, count($this->settingsValues));
		foreach($this->settingsValues as $settingName => $setting){
			CommonTypes::putString($out, (string) $settingName);
			VarInt::writeUnsignedInt($out, $setting->getTypeId()->value);
			$setting->write($out);
		}

		CommonTypes::writeList($out, $this->localizationKeys, static fn(ByteBufferWriter $out, RemotePackSettingsLocalization $localization) => $localization->write($out));
	}
}
