namespace DeliveryDomain.Classes.Shipment
{
    using DeliveryDomain.Enums;

    public interface UseDeliveryTariff
    {
        float CalculateCost(Shipment shipment);
    }

    public class EconomyTariff : UseDeliveryTariff
    {
        public float CalculateCost(Shipment shipment)
        {
            
        }
    }

    public class StandartTariff : UseDeliveryTariff
    {
        public float CalculateCost(Shipment shipment)
        {

        }
    }

    public class ExpressTariff : UseDeliveryTariff
    {
        public float CalculateCost(Shipment shipment)
        {

        }
    }


}