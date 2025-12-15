var j = 0;
EquipmentIDList = [];
EquipmentDescList = [];
CurrentEquipmentIDList = [];
CurrentEquipmentDescList = [];

for (var i = 0; i < InputEquipmentIDList.length; i++)
{
	if (CurrentEquipmentID == InputEquipmentIDList[i])
	{
		CurrentEquipmentDescList[0] = InputEquipmentDescList[i];
		CurrentEquipmentIDList[0] = InputEquipmentIDList[i];
	}
	else
	{
		EquipmentDescList[j] = InputEquipmentDescList[i];
		EquipmentIDList[j] = InputEquipmentIDList[i];
		j++;
	}
		
}