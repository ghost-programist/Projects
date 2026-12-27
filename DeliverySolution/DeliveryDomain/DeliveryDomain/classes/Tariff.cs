namespace DeliveryDomain.Classes.Shipment
{
    using DeliveryDomain.Enums;

    public interface UseDeliveryTariff
    {
        decimal CalculateCost(Shipment shipment);
    }

    public class DeliveryTariff
    {
        private DeliveryTariff Tariff { get;}
    }

}