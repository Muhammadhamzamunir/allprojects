import React, { useState, useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import Input from '../../../../modules/atoms/input';
import Toggle from '../../../../modules/atoms/toggle';
import Button from '../../../../modules/atoms/button';
import { Copy } from '../../../../components/svgIcons/copy';
import { Close } from '../../../../components/svgIcons/close';
import {
  useGetSubscriptionPlanPricesQuery,
  useUpdateSubscriptionPlanMutation,
} from '../../../../store/api/admin/settingApi';
import Loader from '../../../../modules/atoms/loader';

export default function EditPlan() {
  const navigate = useNavigate();
  const { planId } = useParams();
  const { data: subscriptionPlanPricesData, isLoading: isLoadingPlan } =
    useGetSubscriptionPlanPricesQuery();
  const [updateSubscriptionPlan, { isLoading: isUpdating }] = useUpdateSubscriptionPlanMutation();

  const [formName, setFormName] = useState('');
  const [dynamicFields, setDynamicFields] = useState([
    { id: 1, name: '', label: '', required: false },
  ]);

  useEffect(() => {
    if (subscriptionPlanPricesData?.data && planId) {
      const plan = subscriptionPlanPricesData.data.find(p => p._id === planId);
      if (plan) {
        setFormName(plan.name);
        // Convert features to dynamic fields
        if (plan.features && Array.isArray(plan.features) && plan.features.length > 0) {
          setDynamicFields(
            plan.features.map((feature, index) => ({
              id: index + 1,
              name: '',
              label: feature,
              required: false,
            }))
          );
        } else {
          // Default field if no features
          setDynamicFields([{ id: 1, name: '', label: '', required: false }]);
        }
      }
    }
  }, [subscriptionPlanPricesData, planId]);

  const handleAddField = () => {
    setDynamicFields([...dynamicFields, { id: Date.now(), name: '', label: '', required: false }]);
  };

  const handleRemoveField = id => {
    setDynamicFields(dynamicFields.filter(field => field.id !== id));
  };

  const handleCopyField = field => {
    setDynamicFields([...dynamicFields, { ...field, id: Date.now() }]);
  };

  const handleFieldChange = (id, field, value) => {
    setDynamicFields(dynamicFields.map(f => (f.id === id ? { ...f, [field]: value } : f)));
  };

  const handleUpdate = async () => {
    const features = dynamicFields.map(field => field.label).filter(Boolean);
    const payload = {
      planId,
      name: formName,
      features,
    };

    try {
      await updateSubscriptionPlan(payload).unwrap();
      navigate('/admin/settings/payment-and-subscription/subscription-plan');
    } catch (error) {
      console.error('Failed to update plan:', error);
    }
  };

  if (isLoadingPlan) {
    return (
      <div className="bg-[#E6EDED] rounded-2xl p-6 lg:max-w-2xl max-w-full flex items-center justify-center min-h-[400px]">
        <Loader size={48} color="#004C4C" />
      </div>
    );
  }

  return (
    <div className="bg-[#E6EDED] rounded-2xl p-6 lg:max-w-2xl max-w-full">
      <h1 className="text-2xl font-medium text-black mb-6 font-outfit">Edit Plan</h1>

      <div className="space-y-6">
        {/* Form Name */}
        <div>
          <label className="block text-sm font-medium text-[#0A2E2E] mb-2 font-outfit">
            Form Name
          </label>
          <Input
            type="text"
            value={formName}
            onChange={e => setFormName(e.target.value)}
            variant="filled"
            size="lg"
            className="bg-white"
          />
        </div>
        <div>
          <label className="block text-sm font-medium text-[#0a2e2e] ">Features</label>
        </div>
        {dynamicFields.map((field, index) => (
          <div
            key={field.id}
            className="flex  gap-4 items-center justify-between bg-white rounded-2xl p-6"
          >
            <div className="flex-1">
              <Input
                type="text"
                value={field.label}
                onChange={e => handleFieldChange(field.id, 'label', e.target.value)}
                placeholder=""
                variant="outline"
                size="md"
                className="bg-white w-full! flex-1! "
              />
            </div>
            <div className="flex items-center justify-between">
              <div className="flex items-center gap-2">
                <button
                  type="button"
                  onClick={() => handleCopyField(field)}
                  className="p-2 bg-[#E6EDED] hover:bg-[#E6EDED] cursor-pointer rounded-lg transition-colors"
                  aria-label="Copy field"
                >
                  <Copy className="h-4 w-4 text-gray-600" />
                </button>
                <button
                  type="button"
                  onClick={() => handleRemoveField(field.id)}
                  className="p-2 bg-[#E6EDED] hover:bg-[#E6EDED] cursor-pointer rounded-lg transition-colors"
                  aria-label="Remove field"
                >
                  <Close className="h-4 w-4 text-red-600" />
                </button>
              </div>
            </div>
          </div>
        ))}

        {/* Add Field Button */}
        <button
          type="button"
          onClick={handleAddField}
          className="w-full py-3 px-4 border-2 border-dashed border-[#004C4C] rounded-xl text-[#004C4C] font-medium  cursor-pointer transition-colors font-outfit"
        >
          + Add Field
        </button>

        {/* Update Button */}
        <div className="flex justify-center pt-4">
          <Button
            variant="tertiary"
            size="lg"
            className="w-full bg-[#004C4C] hover:bg-[#003333] text-white font-outfit"
            onClick={handleUpdate}
            disabled={isUpdating}
          >
            {isUpdating ? <Loader size={20} color="#ffffff" /> : 'Update'}
          </Button>
        </div>
      </div>
    </div>
  );
}
